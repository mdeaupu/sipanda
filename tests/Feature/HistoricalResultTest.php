<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\KnowledgeBase\UpdateDiseaseSymptomRuleAction;
use App\Models\Consultation;
use App\Models\DiagnosisEvidence;
use App\Models\DiagnosisResult;
use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class HistoricalResultTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        Artisan::call('db:seed');
    }

    public function test_historical_result_unchanged_after_rule_update(): void
    {
        $p01 = Disease::where('code', 'P01')->first();
        $g01 = Symptom::where('code', 'G01')->first();

        // CF Rule saat ini: P01 <- G01 dengan CF 1.0
        $rule = DiseaseSymptomRule::where('disease_id', $p01->id)
            ->where('symptom_id', $g01->id)
            ->first();

        $this->assertNotNull($rule);
        $this->assertSame(1.0, (float) $rule->cf_rule);

        // Buat consultation dan hasil diagnosis dengan CF rule lama
        $consultation = Consultation::create([
            'public_id' => 'test-historical-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'historical-token'),
            'display_name' => 'Historical User',
            'age' => 40,
            'status' => 'completed',
            'knowledge_base_snapshot' => [
                'disease_count' => 10,
                'symptom_count' => 41,
                'rule_count' => 52,
                'generated_at' => now()->toISOString(),
            ],
            'consulted_at' => now(),
        ]);

        // Simpan diagnosis result dengan snapshot (menggunakan cf_rule lama 1.0)
        $diagnosisResult = DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p01->id,
            'disease_code_snapshot' => 'P01',
            'disease_name_snapshot' => 'Selulitis Orbitalis',
            'final_cf' => 0.8, // CF_User 0.8 * CF_Rule 1.0 = 0.8
            'ranking' => 1,
            'result_status' => 'matched',
        ]);

        // Simpan evidence dengan snapshot cf_rule
        DiagnosisEvidence::create([
            'diagnosis_result_id' => $diagnosisResult->id,
            'symptom_id' => $g01->id,
            'symptom_code_snapshot' => 'G01',
            'symptom_name_snapshot' => 'Mata nyeri hebat',
            'cf_user' => 0.8,
            'cf_rule_snapshot' => 1.0, // Snapshot dari waktu konsultasi
            'cf_evidence' => 0.8, // 0.8 * 1.0
            'combine_position' => 1,
            'combined_cf_after' => 0.8,
            'evidence_type' => 'supporting',
        ]);

        // Verifikasi hasil awal
        $this->assertSame(0.8, (float) $diagnosisResult->final_cf);
        $this->assertSame(1.0, (float) $diagnosisResult->diagnosisEvidences()->first()->cf_rule_snapshot);

        // Sekarang ubah CF Rule master dari 1.0 menjadi 0.4
        $action = app(UpdateDiseaseSymptomRuleAction::class);
        $action->execute($rule, [
            'disease_id' => $p01->id,
            'symptom_id' => $g01->id,
            'cf_rule' => 0.4,
            'source_note' => 'updated',
            'is_active' => true,
        ]);

        // CF Rule master sudah berubah
        $rule->refresh();
        $this->assertSame(0.4, (float) $rule->cf_rule);

        // Tapi hasil konsultasi lama TIDAK boleh berubah (snapshot tetap)
        $diagnosisResult->refresh();
        $this->assertSame(0.8, (float) $diagnosisResult->final_cf);
        $this->assertSame(1.0, (float) $diagnosisResult->diagnosisEvidences()->first()->cf_rule_snapshot);
        $this->assertSame(0.8, (float) $diagnosisResult->diagnosisEvidences()->first()->cf_evidence);

        // Snapshot knowledge base pada consultation juga tetap
        $consultation->refresh();
        $this->assertSame(52, $consultation->knowledge_base_snapshot['rule_count']);
    }
}
