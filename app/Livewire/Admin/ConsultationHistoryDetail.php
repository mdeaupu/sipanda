<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Consultation;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ConsultationHistoryDetail extends Component
{
    public string $publicId = '';

    public Consultation $consultation;

    public array $results = [];

    public array $logicTrace = [];

    public array $kbSnapshot = [];

    public array $symptoms = [];

    public function mount(string $publicId): void
    {
        $this->publicId = $publicId;
        $this->consultation = Consultation::where('public_id', $publicId)->firstOrFail();

        $this->kbSnapshot = $this->consultation->knowledge_base_snapshot ?? [];

        foreach ($this->consultation->diagnosisResults()->orderBy('ranking')->get() as $result) {
            $evidences = $result->diagnosisEvidences()->orderBy('combine_position')->get()->map(fn ($e) => [
                'symptom_code' => $e->symptom_code_snapshot,
                'symptom_name' => $e->symptom_name_snapshot,
                'cf_user' => (float) $e->cf_user,
                'cf_rule' => (float) $e->cf_rule_snapshot,
                'cf_evidence' => (float) $e->cf_evidence,
                'combine_position' => (int) $e->combine_position,
                'combined_cf_after' => $e->combined_cf_after ? (float) $e->combined_cf_after : null,
                'evidence_type' => $e->evidence_type,
            ])->toArray();

            $this->results[] = [
                'disease_code' => $result->disease_code_snapshot,
                'disease_name' => $result->disease_name_snapshot,
                'final_cf' => (float) $result->final_cf,
                'percentage' => max(0.0, (float) $result->final_cf) * 100,
                'ranking' => (int) $result->ranking,
                'result_status' => $result->result_status,
                'evidences' => $evidences,
            ];
        }

        $this->logicTrace = $this->consultation->consultationLogicRules()->get()->map(fn ($lr) => [
            'rule_code' => $lr->rule_code_snapshot,
            'rule_type' => $lr->rule_type_snapshot,
            'matched' => $lr->matched,
            'trace' => $lr->trace_snapshot,
        ])->toArray();

        $this->symptoms = $this->consultation->consultationSymptoms()->get()->map(fn ($s) => [
            'symptom_code' => $s->symptom_code_snapshot,
            'symptom_name' => $s->symptom_name_snapshot,
            'user_cf' => (float) $s->user_cf,
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.admin.consultation-history-detail', [
            'consultation' => $this->consultation,
            'results' => $this->results,
            'logicTrace' => $this->logicTrace,
            'kbSnapshot' => $this->kbSnapshot,
            'symptoms' => $this->symptoms,
        ]);
    }
}
