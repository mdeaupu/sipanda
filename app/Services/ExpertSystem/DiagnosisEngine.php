<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\LogicRule;
use App\Models\Symptom;
use App\DTO\ExpertSystem\EvidenceDto;

readonly class DiagnosisEngine
{
    public function __construct(
        private EvidenceProcessor $evidenceProcessor,
        private RuleEvaluator $ruleEvaluator,
        private CertaintyFactorCalculator $calculator,
    ) {}

    /**
     * @param array{ symptom_id: int, cf_user: float }[] $rawEvidence
     * @return array{
     *   results: list<array{disease: Disease, final_cf: float, evidence: list<EvidenceDto>, combine_steps: list<float>}>,
     *   logic_trace: list<array{rule_code: string, rule_type: string, matched: bool, trace: array}>
     * }
     */
    public function run(array $rawEvidence): array
    {
        $processed = $this->evidenceProcessor->process($rawEvidence);
        $selectedSymptomIds = array_unique(array_map(fn (array $e): int => $e['symptom_id'], $rawEvidence));
        $logicTrace = $this->ruleEvaluator->evaluate($selectedSymptomIds);

        // Kelompokkan evidence per disease_id
        $evidenceByDisease = [];
        foreach ($processed as $idx => $item) {
            $diseaseId = $item['disease_id'];
            if (! isset($evidenceByDisease[$diseaseId])) {
                $evidenceByDisease[$diseaseId] = [];
            }
            $evidenceByDisease[$diseaseId][] = array_merge($item, ['position' => $idx]);
        }

        $results = [];
        foreach ($evidenceByDisease as $diseaseId => $items) {
            $disease = Disease::find($diseaseId);
            if (! $disease) {
                continue;
            }

            // Deduplikasi berdasarkan (disease_id, symptom_id)
            $seenSymptoms = [];
            $uniqueItems = [];
            foreach ($items as $item) {
                $key = $item['symptom']->id;
                if (isset($seenSymptoms[$key])) {
                    continue;
                }
                $seenSymptoms[$key] = true;
                $uniqueItems[] = $item;
            }

            // Urutkan ulang setelah dedup: symptom.code ASC, id ASC
            usort($uniqueItems, function (array $a, array $b): int {
                $codeCmp = strcmp($a['symptom']->code, $b['symptom']->code);
                if ($codeCmp !== 0) {
                    return $codeCmp;
                }
                return $a['symptom']->id <=> $b['symptom']->id;
            });

            // Hitung CF evidence dan combine
            $evidenceDtos = [];
            $cfValues = [];
            $combineSteps = [];
            $position = 1;

            foreach ($uniqueItems as $item) {
                $cfEvidence = $this->calculator->calculateEvidence($item['cf_user'], $item['cf_rule']);
                $cfValues[] = $cfEvidence;

                $evidenceDtos[] = new EvidenceDto(
                    symptomCode: $item['symptom']->code,
                    symptomName: $item['symptom']->name,
                    cfUser: $item['cf_user'],
                    cfRule: $item['cf_rule'],
                    cfEvidence: $cfEvidence,
                    evidenceType: $item['evidence_type'],
                    combinePosition: $position++,
                );
            }

            $combinedSteps = $this->calculator->combineAll($cfValues);
            $finalCf = count($combinedSteps) > 0 ? end($combinedSteps) : 0.0;

            // Set combined_cf_after pada DTO
            foreach ($evidenceDtos as $i => $dto) {
                if (isset($combinedSteps[$i])) {
                    $evidenceDtos[$i] = new EvidenceDto(
                        symptomCode: $dto->symptomCode,
                        symptomName: $dto->symptomName,
                        cfUser: $dto->cfUser,
                        cfRule: $dto->cfRule,
                        cfEvidence: $dto->cfEvidence,
                        evidenceType: $dto->evidenceType,
                        combinePosition: $dto->combinePosition,
                        combinedCfAfter: $combinedSteps[$i],
                    );
                }
            }

            $results[] = [
                'disease' => $disease,
                'final_cf' => $finalCf,
                'evidence' => $evidenceDtos,
                'combine_steps' => $combinedSteps,
            ];
        }

        return [
            'results' => $results,
            'logic_trace' => $logicTrace,
        ];
    }
}
