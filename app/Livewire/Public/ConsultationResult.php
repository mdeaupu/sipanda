<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\Consultation;
use App\Models\Disease;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class ConsultationResult extends Component
{
    public string $publicId = '';

    public string $token = '';

    public array $results = [];

    public array $logicTrace = [];

    public bool $isValidToken = false;

    public string $errorMessage = '';

    public Consultation $consultation;

    public array $redFlagWarnings = [];

    public function mount(string $publicId): void
    {
        $this->publicId = $publicId;
        $this->consultation = Consultation::where('public_id', $publicId)->first();

        if (! $this->consultation) {
            $this->errorMessage = 'Konsultasi tidak ditemukan.';

            return;
        }

        // Verifikasi token
        $rawToken = session('consultation_token_'.$publicId) ?? request()->query('token');
        if ($rawToken && hash_equals($this->consultation->session_token_hash, hash('sha256', $rawToken))) {
            $this->isValidToken = true;
            $this->token = $rawToken;
        } else {
            $this->isValidToken = false;
            $this->errorMessage = 'Akses tidak diizinkan. Token sesi tidak valid.';

            return;
        }

        // Muat hasil
        $this->loadResults();
    }

    protected function loadResults(): void
    {
        $results = [];
        $redFlagWarnings = [];

        // Eager load untuk menghindari N+1 query
        $consultation = $this->consultation->load([
            'diagnosisResults.diagnosisEvidences',
            'consultationSymptoms.symptom',
        ]);

        foreach ($this->consultation->diagnosisResults->sortBy('ranking') as $result) {
            $evidences = $result->diagnosisEvidences->sortBy('combine_position')->map(fn ($e) => [
                'symptom_code' => $e->symptom_code_snapshot,
                'symptom_name' => $e->symptom_name_snapshot,
                'cf_user' => (float) $e->cf_user,
                'cf_rule' => (float) $e->cf_rule_snapshot,
                'cf_evidence' => (float) $e->cf_evidence,
                'combine_position' => (int) $e->combine_position,
                'combined_cf_after' => $e->combined_cf_after ? (float) $e->combined_cf_after : null,
                'evidence_type' => $e->evidence_type,
            ])->toArray();

            $results[] = [
                'disease_code' => $result->disease_code_snapshot,
                'disease_name' => $result->disease_name_snapshot,
                'final_cf' => (float) $result->final_cf,
                'percentage' => max(0.0, (float) $result->final_cf) * 100,
                'ranking' => (int) $result->ranking,
                'result_status' => $result->result_status,
                'evidences' => $evidences,
            ];

            // Red flag warning — gunakan snapshot agar tetap tampil meskipun disease master dinonaktifkan
            if ($result->final_cf > 0) {
                if (in_array($result->disease_code_snapshot, ['P01', 'P07', 'P10'], true)) {
                    $redFlagWarnings[] = [
                        'disease_code' => $result->disease_code_snapshot,
                        'disease_name' => $result->disease_name_snapshot,
                        'warning' => 'Peringatan medis: '.$result->disease_name_snapshot.' terdeteksi sebagai kondisi serius. Segera cari pertolongan dokter.',
                    ];
                }
            }
        }

        // Cek gejala red-flag yang dipilih (gunakan relasi yang sudah di-eager-load)
        $redFlagSymptoms = $consultation->consultationSymptoms
            ->where('symptom.is_red_flag', true);

        foreach ($redFlagSymptoms as $rs) {
            $redFlagWarnings[] = [
                'disease_code' => null,
                'disease_name' => null,
                'warning' => 'Peringatan medis: Gejala "'.$rs->symptom_name_snapshot.'" dapat menjadi pemicu kondisi serius. Segera cari pertolongan dokter.',
            ];
        }

        $this->results = $results;
        $this->logicTrace = $consultation->consultationLogicRules()->get()->map(fn ($lr) => [
            'rule_code' => $lr->rule_code_snapshot,
            'rule_type' => $lr->rule_type_snapshot,
            'matched' => $lr->matched,
            'trace' => $lr->trace_snapshot,
        ])->toArray();
        $this->redFlagWarnings = $redFlagWarnings;
    }

    public function render()
    {
        return view('livewire.public.consultation-result', [
            'results' => $this->results,
            'logicTrace' => $this->logicTrace,
            'redFlagWarnings' => $this->redFlagWarnings,
            'isValidToken' => $this->isValidToken,
            'errorMessage' => $this->errorMessage,
        ]);
    }
}
