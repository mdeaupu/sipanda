<?php

declare(strict_types=1);

namespace App\Actions\Consultation;

use App\DTO\ExpertSystem\EvidenceDto;
use App\Models\Consultation;
use App\Models\ConsultationLogicRule;
use App\Models\ConsultationSymptom;
use App\Models\DiagnosisEvidence;
use App\Models\DiagnosisResult;
use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\LogicRule;
use App\Models\Symptom;
use App\Services\ExpertSystem\CertaintyFactorCalculator;
use App\Services\ExpertSystem\DiagnosisEngine;
use App\Services\ExpertSystem\EvidenceProcessor;
use App\Services\ExpertSystem\RuleEvaluator;
use Illuminate\Support\Facades\DB;

readonly class SubmitConsultationAction
{
    public function __construct(
        private EvidenceProcessor $evidenceProcessor,
        private RuleEvaluator $ruleEvaluator,
        private CertaintyFactorCalculator $calculator,
        private DiagnosisEngine $diagnosisEngine,
    ) {}

    /**
     * @param  array{ display_name?: string, age?: int, symptoms: list<array{symptom_id: int, cf_user: float}> }  $input
     * @return array{consultation: Consultation, results: list<array{disease: Disease, final_cf: float, evidence: list<EvidenceDto>, combine_steps: list<float>}>, logic_trace: list<array>}
     *
     * @throws \Exception
     */
    public function execute(array $input, string $publicId, string $rawToken): array
    {
        $consultation = Consultation::where('public_id', $publicId)->firstOrFail();

        // Guard: konsultasi yang sudah selesai tidak boleh diproses ulang
        if ($consultation->status === 'completed') {
            throw new \Exception('Konsultasi sudah selesai dan tidak dapat diproses ulang.');
        }

        // Verifikasi token sesi
        $storedHash = hash('sha256', $rawToken);
        if (! hash_equals($consultation->session_token_hash, $storedHash)) {
            throw new \Exception('Token sesi tidak valid.');
        }

        // Validasi server-side: hanya gejala aktif dan CF_User yang sah
        $allowedCfUser = [0.0, 0.4, 0.6, 0.8, 1.0];
        $validSymptoms = [];
        $seenSymptomIds = [];

        foreach ($input['symptoms'] ?? [] as $item) {
            $symptomId = (int) $item['symptom_id'];

            // Deduplikasi berdasarkan symptom_id (pertahankan entri pertama)
            if (isset($seenSymptomIds[$symptomId])) {
                continue;
            }

            $symptom = Symptom::where('id', $symptomId)->where('is_active', true)->first();
            if (! $symptom) {
                continue;
            }

            $cfUser = (float) $item['cf_user'];
            if (! in_array($cfUser, $allowedCfUser, true)) {
                continue;
            }

            // Abaikan gejala dengan confidence <= 0.0 (tidak masuk consultation_symptoms)
            if ($cfUser <= 0.0) {
                continue;
            }

            $seenSymptomIds[$symptomId] = true;

            $validSymptoms[] = [
                'symptom_id' => $symptom->id,
                'cf_user' => $cfUser,
            ];
        }

        // Jika tidak ada evidence relevan (semua 0.0 atau kosong), beri status no_match
        $hasRelevantEvidence = false;
        foreach ($validSymptoms as $item) {
            if ($item['cf_user'] > 0.0) {
                $hasRelevantEvidence = true;
                break;
            }
        }

        $engineResult = $this->diagnosisEngine->run($validSymptoms);

        // Simpan snapshot knowledge base
        $kbSnapshot = [
            'disease_count' => Disease::count(),
            'symptom_count' => Symptom::count(),
            'rule_count' => DiseaseSymptomRule::count(),
            'logic_rule_count' => LogicRule::count(),
            'generated_at' => now()->toISOString(),
        ];

        $result = DB::transaction(function () use (
            $consultation,
            $validSymptoms,
            $engineResult,
            $kbSnapshot,
            $input

        ) {
            // Update consultation
            $consultation->update([
                'display_name' => $input['display_name'] ?? null,
                'age' => $input['age'] ?? null,
                'status' => 'completed',
                'knowledge_base_snapshot' => $kbSnapshot,
                'consulted_at' => now(),
            ]);

            // Simpan consultation_symptoms (idempoten via updateOrCreate)
            foreach ($validSymptoms as $item) {
                $symptom = Symptom::find($item['symptom_id']);
                ConsultationSymptom::updateOrCreate(
                    [
                        'consultation_id' => $consultation->id,
                        'symptom_id' => $symptom->id,
                    ],
                    [
                        'user_cf' => $item['cf_user'],
                        'symptom_code_snapshot' => $symptom->code,
                        'symptom_name_snapshot' => $symptom->name,
                    ]
                );
            }

            // Simpan diagnosis_results dan diagnosis_evidences
            $results = [];
            foreach ($engineResult['results'] as $idx => $engineResultItem) {
                $disease = $engineResultItem['disease'];
                $finalCf = $engineResultItem['final_cf'];
                $evidence = $engineResultItem['evidence'];

                $diagnosisResult = DiagnosisResult::create([
                    'consultation_id' => $consultation->id,
                    'disease_id' => $disease->id,
                    'disease_code_snapshot' => $disease->code,
                    'disease_name_snapshot' => $disease->name,
                    'final_cf' => $finalCf,
                    'ranking' => $idx + 1,
                    'result_status' => $this->determineResultStatus($finalCf, $evidence),
                ]);

                foreach ($evidence as $evidenceItem) {
                    DiagnosisEvidence::create([
                        'diagnosis_result_id' => $diagnosisResult->id,
                        'symptom_id' => $evidenceItem->symptomCode
                            ? Symptom::where('code', $evidenceItem->symptomCode)->value('id')
                            : null,
                        'symptom_code_snapshot' => $evidenceItem->symptomCode,
                        'symptom_name_snapshot' => $evidenceItem->symptomName,
                        'cf_user' => $evidenceItem->cfUser,
                        'cf_rule_snapshot' => $evidenceItem->cfRule,
                        'cf_evidence' => $evidenceItem->cfEvidence,
                        'combine_position' => $evidenceItem->combinePosition,
                        'combined_cf_after' => $evidenceItem->combinedCfAfter,
                        'evidence_type' => $evidenceItem->evidenceType,
                    ]);
                }

                $results[] = [
                    'disease' => $disease,
                    'final_cf' => $finalCf,
                    'evidence' => $evidence,
                    'combine_steps' => $engineResultItem['combine_steps'],
                ];
            }

            // Simpan consultation_logic_rules
            foreach ($engineResult['logic_trace'] as $traceItem) {
                ConsultationLogicRule::create([
                    'consultation_id' => $consultation->id,
                    'logic_rule_id' => null,
                    'rule_code_snapshot' => $traceItem['rule_code'],
                    'rule_type_snapshot' => $traceItem['rule_type'],
                    'matched' => $traceItem['matched'],
                    'trace_snapshot' => $traceItem['trace'],
                ]);
            }

            return [
                'consultation' => $consultation,
                'results' => $results,
                'logic_trace' => $engineResult['logic_trace'],
            ];
        });

        return $result;
    }

    private function determineResultStatus(float $finalCf, array $evidence): string
    {
        $hasSupporting = false;
        $hasOpposing = false;

        foreach ($evidence as $e) {
            if ($e->evidenceType === 'supporting') {
                $hasSupporting = true;
            } elseif ($e->evidenceType === 'opposing') {
                $hasOpposing = true;
            }
        }

        if ($finalCf > 0.0) {
            return $hasSupporting ? 'matched' : 'opposed';
        }

        if ($finalCf < 0.0) {
            return 'opposed';
        }

        return 'no_match';
    }
}
