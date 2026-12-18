<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\CreateDiseaseSymptomRuleAction;
use App\Actions\KnowledgeBase\UpdateDiseaseSymptomRuleAction;
use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CfRuleForm extends Component
{
    public ?DiseaseSymptomRule $rule = null;

    public bool $isEdit = false;

    public string $diseaseId = '';

    public string $symptomId = '';

    public string $cfRule = '';

    public string $sourceNote = '';

    public bool $isActive = true;

    public function mount(?int $ruleId = null): void
    {
        if ($ruleId) {
            $this->rule = DiseaseSymptomRule::findOrFail($ruleId);
            $this->isEdit = true;
            $this->diseaseId = (string) $this->rule->disease_id;
            $this->symptomId = (string) $this->rule->symptom_id;
            $this->cfRule = (string) $this->rule->cf_rule;
            $this->sourceNote = $this->rule->source_note ?? '';
            $this->isActive = (bool) $this->rule->is_active;
        }
    }

    public function updatedDiseaseId(): void
    {
        $this->validateOnly('diseaseId', [
            'diseaseId' => 'required|exists:diseases,id',
        ]);
    }

    public function updatedSymptomId(): void
    {
        $this->validateOnly('symptomId', [
            'symptomId' => 'required|exists:symptoms,id',
        ]);
    }

    public function save(CreateDiseaseSymptomRuleAction $createAction, UpdateDiseaseSymptomRuleAction $updateAction): void
    {
        if ($this->isEdit) {
            $this->validate([
                'diseaseId' => 'required|exists:diseases,id',
                'symptomId' => 'required|exists:symptoms,id',
                'cfRule' => 'required|numeric|between:-1,1',
            ]);

            // Cek keunikan kombinasi disease_id + symptom_id, kecualikan rule saat ini
            $exists = DiseaseSymptomRule::where('disease_id', $this->diseaseId)
                ->where('symptom_id', $this->symptomId)
                ->where('id', '!=', $this->rule?->id)
                ->exists();

            if ($exists) {
                $this->addError('cfRule', 'Pasangan penyakit dan gejala sudah ada pada aturan lain.');

                return;
            }

            $updateAction->execute($this->rule, [
                'disease_id' => (int) $this->diseaseId,
                'symptom_id' => (int) $this->symptomId,
                'cf_rule' => (float) $this->cfRule,
                'source_note' => $this->sourceNote ?: null,
                'is_active' => $this->isActive,
            ]);

            $this->redirectRoute('admin.cf-rules.index', navigate: true);
        } else {
            $this->validate([
                'diseaseId' => 'required|exists:diseases,id',
                'symptomId' => 'required|exists:symptoms,id',
                'cfRule' => 'required|numeric|between:-1,1',
            ]);

            $exists = DiseaseSymptomRule::where('disease_id', $this->diseaseId)
                ->where('symptom_id', $this->symptomId)
                ->exists();

            if ($exists) {
                $this->addError('cfRule', 'Pasangan penyakit dan gejala sudah ada.');

                return;
            }

            $createAction->execute([
                'disease_id' => (int) $this->diseaseId,
                'symptom_id' => (int) $this->symptomId,
                'cf_rule' => (float) $this->cfRule,
                'source_note' => $this->sourceNote ?: null,
            ]);

            $this->redirectRoute('admin.cf-rules.index', navigate: true);
        }
    }

    public function diseases()
    {
        return Disease::where('is_active', true)->orderBy('code')->get();
    }

    public function symptoms()
    {
        return Symptom::where('is_active', true)->orderBy('code')->get();
    }

    public function render()
    {
        return view('livewire.admin.cf-rule-form', [
            'rule' => $this->rule,
            'diseases' => $this->diseases(),
            'symptoms' => $this->symptoms(),
        ]);
    }
}
