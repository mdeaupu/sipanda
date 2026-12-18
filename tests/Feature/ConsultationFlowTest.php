<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Consultation\SubmitConsultationAction;
use App\Models\Consultation;
use App\Models\Disease;
use App\Models\Symptom;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ConsultationFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        Artisan::call('db:seed');
    }

    public function test_anonymous_consultation_completes_with_snapshot(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();
        $p01 = Disease::where('code', 'P01')->first();

        // Buat consultation draft manual (mirip StartConsultationAction)
        $consultation = Consultation::create([
            'public_id' => 'test-flow-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'raw-token-001'),
            'display_name' => 'Test User',
            'age' => 25,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        session(['consultation_token_test-flow-001' => 'raw-token-001']);

        // Submit konsultasi dengan G01 (CF 0.8) untuk P01
        $action = app(SubmitConsultationAction::class);
        $result = $action->execute([
            'display_name' => 'Test User',
            'age' => 25,
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.8],
            ],
        ], 'test-flow-001', 'raw-token-001');

        // Konsultasi harus selesai
        $this->assertSame('completed', $result['consultation']->status);
        $this->assertNotNull($result['consultation']->consulted_at);
        $this->assertNotNull($result['consultation']->knowledge_base_snapshot);

        // Snapshot knowledge base harus tersimpan
        $this->assertArrayHasKey('disease_count', $result['consultation']->knowledge_base_snapshot);
        $this->assertArrayHasKey('symptom_count', $result['consultation']->knowledge_base_snapshot);
        $this->assertArrayHasKey('rule_count', $result['consultation']->knowledge_base_snapshot);

        // Harus ada hasil diagnosis
        $this->assertNotEmpty($result['results']);

        // P01 harus ada dalam hasil karena G01 mendukung P01 dengan CF 1.0
        $foundP01 = false;
        foreach ($result['results'] as $r) {
            if ($r['disease']->code === 'P01') {
                $foundP01 = true;
                $this->assertGreaterThan(0, $r['final_cf']);
            }
        }
        $this->assertTrue($foundP01, 'P01 harus muncul dalam hasil diagnosis');
    }

    public function test_snapshot_persists_after_consultation(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-snapshot-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'snapshot-token'),
            'display_name' => 'Snapshot User',
            'age' => 30,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        session(['consultation_token_test-snapshot-001' => 'snapshot-token']);

        $action = app(SubmitConsultationAction::class);
        $action->execute([
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.8],
            ],
        ], 'test-snapshot-001', 'snapshot-token');

        // Ambil consultation dari database untuk verifikasi persistensi
        $saved = Consultation::where('public_id', 'test-snapshot-001')->first();
        $this->assertNotNull($saved->knowledge_base_snapshot);
        $this->assertSame('completed', $saved->status);
    }

    public function test_result_trace_matches_evidence(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-trace-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'trace-token'),
            'display_name' => 'Trace User',
            'age' => null,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        session(['consultation_token_test-trace-001' => 'trace-token']);

        $action = app(SubmitConsultationAction::class);
        $result = $action->execute([
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.8],
            ],
        ], 'test-trace-001', 'trace-token');

        // Setiap diagnosis result harus memiliki diagnosis evidences
        foreach ($result['results'] as $r) {
            $evidences = $r['evidence'];
            $this->assertNotEmpty($evidences, 'Setiap hasil diagnosis harus memiliki evidence');

            foreach ($evidences as $evidence) {
                // cf_evidence harus sama dengan cf_user * cf_rule
                $expectedEvidence = $evidence->cfUser * $evidence->cfRule;
                $this->assertSameWithFloat($expectedEvidence, $evidence->cfEvidence);

                // evidence_type harus sesuai dengan tanda cf_rule
                if ($evidence->cfRule < 0) {
                    $this->assertSame('opposing', $evidence->evidenceType);
                } else {
                    $this->assertSame('supporting', $evidence->evidenceType);
                }
            }
        }
    }

    private function assertSameWithFloat(float $expected, float $actual, string $message = ''): void
    {
        $this->assertTrue(abs($expected - $actual) < 1e-9, $message ?: sprintf('Expected %f, got %f', $expected, $actual));
    }

    public function test_double_submit_duplicate_symptom_does_not_cause_1062(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-double-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'double-token'),
            'display_name' => 'Double User',
            'age' => 25,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        session(['consultation_token_test-double-001' => 'double-token']);

        $action = app(SubmitConsultationAction::class);

        // Submit pertama kali
        $result1 = $action->execute([
            'display_name' => 'Double User',
            'age' => 25,
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.8],
                ['symptom_id' => $g01->id, 'cf_user' => 0.8], // duplikat sengaja
            ],
        ], 'test-double-001', 'double-token');

        $this->assertSame('completed', $result1['consultation']->status);

        // Hanya harus ada 1 baris consultation_symptom (dedup)
        $this->assertCount(1, $result1['consultation']->consultationSymptoms);

        // Submit lagi dengan consultation yang sudah completed harus ditolak
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Konsultasi sudah selesai dan tidak dapat diproses ulang.');

        $action->execute([
            'display_name' => 'Double User',
            'age' => 25,
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.8],
            ],
        ], 'test-double-001', 'double-token');
    }

    public function test_symptom_cf_user_zero_not_inserted_to_consultation_symptoms(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-cf-zero-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'cf-zero-token'),
            'display_name' => 'CF Zero User',
            'age' => 25,
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ]);

        session(['consultation_token_test-cf-zero-001' => 'cf-zero-token']);

        $action = app(SubmitConsultationAction::class);
        $result = $action->execute([
            'display_name' => 'CF Zero User',
            'age' => 25,
            'symptoms' => [
                ['symptom_id' => $g01->id, 'cf_user' => 0.0], // harus diabaikan
            ],
        ], 'test-cf-zero-001', 'cf-zero-token');

        $this->assertSame('completed', $result['consultation']->status);
        // Tidak ada consultation_symptoms karena cf_user = 0.0 diabaikan
        $this->assertCount(0, $result['consultation']->consultationSymptoms);
    }

    public function test_sqlstate_does_not_leak_to_ui_error_message(): void
    {
        $g01 = Symptom::where('code', 'G01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-sql-leak-001',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'leak-token'),
            'display_name' => 'Leak User',
            'age' => 25,
            'status' => 'completed', // sudah completed -> guard aktif
            'knowledge_base_snapshot' => null,
            'consulted_at' => now(),
        ]);

        session(['consultation_token_test-sql-leak-001' => 'leak-token']);

        $action = app(SubmitConsultationAction::class);

        try {
            $action->execute([
                'display_name' => 'Leak User',
                'age' => 25,
                'symptoms' => [
                    ['symptom_id' => $g01->id, 'cf_user' => 0.8],
                ],
            ], 'test-sql-leak-001', 'leak-token');

            $this->fail('Harus melempar exception karena konsultasi sudah completed.');
        } catch (\Exception $e) {
            // Pesan exception harus user-friendly, tidak mengandung SQLSTATE / detail database
            $this->assertStringNotContainsString('SQLSTATE', $e->getMessage());
            $this->assertStringNotContainsString('Integrity constraint violation', $e->getMessage());
            $this->assertStringNotContainsString('duplicate entry', strtolower($e->getMessage()));
            $this->assertStringContainsString('sudah selesai', $e->getMessage());
        }
    }
}
