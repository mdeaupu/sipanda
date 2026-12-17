<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\DiagnosisResult;
use App\Models\Disease;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class MedicalWarningTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        Artisan::call('db:seed');
    }

    public function test_red_flag_warning_appears_for_p01(): void
    {
        $p01 = Disease::where('code', 'P01')->first();
        $this->assertTrue($p01->is_red_flag, 'P01 harus ditandai red flag');

        $consultation = Consultation::create([
            'public_id' => 'test-warning-p01',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'warning-p01-token'),
            'display_name' => 'Warning User',
            'age' => null,
            'status' => 'completed',
            'knowledge_base_snapshot' => [],
            'consulted_at' => now(),
        ]);

        // P01 dengan CF rendah (0.4) - bukan ranking #1
        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p01->id,
            'disease_code_snapshot' => 'P01',
            'disease_name_snapshot' => 'Selulitis Orbitalis',
            'final_cf' => 0.4,
            'ranking' => 2,
            'result_status' => 'matched',
        ]);

        // P02 dengan CF tinggi (0.9) - ranking #1
        $p02 = Disease::where('code', 'P02')->first();
        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p02->id,
            'disease_code_snapshot' => 'P02',
            'disease_name_snapshot' => 'Glaukoma',
            'final_cf' => 0.9,
            'ranking' => 1,
            'result_status' => 'matched',
        ]);

        $this->withSession(['consultation_token_test-warning-p01' => 'warning-p01-token']);

        $response = $this->get('/konsultasi/test-warning-p01/hasil');
        $response->assertStatus(200);
        $response->assertSee('Peringatan medis');
        $response->assertSee('Selulitis Orbitalis');
    }

    public function test_red_flag_warning_appears_for_p07(): void
    {
        $p07 = Disease::where('code', 'P07')->first();
        $this->assertTrue($p07->is_red_flag, 'P07 harus ditandai red flag');

        $consultation = Consultation::create([
            'public_id' => 'test-warning-p07',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'warning-p07-token'),
            'display_name' => 'Warning User',
            'age' => null,
            'status' => 'completed',
            'knowledge_base_snapshot' => [],
            'consulted_at' => now(),
        ]);

        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p07->id,
            'disease_code_snapshot' => 'P07',
            'disease_name_snapshot' => 'Ablasio Retina',
            'final_cf' => 0.3,
            'ranking' => 3,
            'result_status' => 'matched',
        ]);

        $this->withSession(['consultation_token_test-warning-p07' => 'warning-p07-token']);

        $response = $this->get('/konsultasi/test-warning-p07/hasil');
        $response->assertStatus(200);
        $response->assertSee('Peringatan medis');
        $response->assertSee('Ablasio Retina');
    }

    public function test_red_flag_warning_appears_for_p10(): void
    {
        $p10 = Disease::where('code', 'P10')->first();
        $this->assertTrue($p10->is_red_flag, 'P10 harus ditandai red flag');

        $consultation = Consultation::create([
            'public_id' => 'test-warning-p10',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'warning-p10-token'),
            'display_name' => 'Warning User',
            'age' => null,
            'status' => 'completed',
            'knowledge_base_snapshot' => [],
            'consulted_at' => now(),
        ]);

        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p10->id,
            'disease_code_snapshot' => 'P10',
            'disease_name_snapshot' => 'Oftalmia Neonatorum',
            'final_cf' => 0.2,
            'ranking' => 5,
            'result_status' => 'matched',
        ]);

        $this->withSession(['consultation_token_test-warning-p10' => 'warning-p10-token']);

        $response = $this->get('/konsultasi/test-warning-p10/hasil');
        $response->assertStatus(200);
        $response->assertSee('Peringatan medis');
        $response->assertSee('Oftalmia Neonatorum');
    }

    public function test_no_medical_warning_for_non_red_flag_disease(): void
    {
        $p04 = Disease::where('code', 'P04')->first();
        $this->assertFalse($p04->is_red_flag, 'P04 tidak boleh ditandai red flag');

        $consultation = Consultation::create([
            'public_id' => 'test-no-warning',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'no-warning-token'),
            'display_name' => 'Warning User',
            'age' => null,
            'status' => 'completed',
            'knowledge_base_snapshot' => [],
            'consulted_at' => now(),
        ]);

        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p04->id,
            'disease_code_snapshot' => 'P04',
            'disease_name_snapshot' => 'Konjungtivitis',
            'final_cf' => 0.9,
            'ranking' => 1,
            'result_status' => 'matched',
        ]);

        $this->withSession(['consultation_token_test-no-warning' => 'no-warning-token']);

        $response = $this->get('/konsultasi/test-no-warning/hasil');
        $response->assertStatus(200);
        $response->assertDontSee('Peringatan medis');
    }

    public function test_red_flag_warning_independent_of_ranking(): void
    {
        // P01 (red flag) dengan CF terendah masih harus menampilkan peringatan
        $p01 = Disease::where('code', 'P01')->first();

        $consultation = Consultation::create([
            'public_id' => 'test-ranking-independent',
            'user_id' => null,
            'session_token_hash' => hash('sha256', 'ranking-token'),
            'display_name' => 'Warning User',
            'age' => null,
            'status' => 'completed',
            'knowledge_base_snapshot' => [],
            'consulted_at' => now(),
        ]);

        // P01 ranking terakhir dengan CF 0.1
        DiagnosisResult::create([
            'consultation_id' => $consultation->id,
            'disease_id' => $p01->id,
            'disease_code_snapshot' => 'P01',
            'disease_name_snapshot' => 'Selulitis Orbitalis',
            'final_cf' => 0.1,
            'ranking' => 10,
            'result_status' => 'matched',
        ]);

        $this->withSession(['consultation_token_test-ranking-independent' => 'ranking-token']);

        $response = $this->get('/konsultasi/test-ranking-independent/hasil');
        $response->assertStatus(200);
        $response->assertSee('Peringatan medis');
        $response->assertSee('Selulitis Orbitalis');
    }
}
