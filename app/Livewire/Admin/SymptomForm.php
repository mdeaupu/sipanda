<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\CreateSymptomAction;
use App\Actions\KnowledgeBase\UpdateSymptomAction;
use App\Models\Symptom;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class SymptomForm extends Component
{
    public ?Symptom $symptom = null;

    public bool $isEdit = false;

    public string $code = '';

    public string $name = '';

    public string $description = '';

    public string $question = '';

    public ?string $urgencyLevel = null;

    public bool $isActive = true;

    public bool $isRedFlag = false;

    public function mount(?int $symptomId = null): void
    {
        if ($symptomId) {
            $this->symptom = Symptom::findOrFail($symptomId);
            $this->isEdit = true;
            $this->code = $this->symptom->code;
            $this->name = $this->symptom->name;
            $this->description = $this->symptom->description ?? '';
            $this->question = $this->symptom->question ?? '';
            $this->isActive = (bool) $this->symptom->is_active;
            $this->isRedFlag = (bool) $this->symptom->is_red_flag;
        }
    }

    public function save(CreateSymptomAction $createAction, UpdateSymptomAction $updateAction): void
    {
        if ($this->isEdit) {
            $this->validate([
                'code' => 'required|string|max:10|unique:symptoms,code,'.$this->symptom->id,
                'name' => 'required|string|max:180',
                'question' => 'required|string',
            ]);

            $updateAction->execute($this->symptom, [
                'name' => $this->name,
                'description' => $this->description ?: null,
                'question' => $this->question,
                'is_active' => $this->isActive,
                'is_red_flag' => $this->isRedFlag,
            ]);

            $this->redirectRoute('admin.symptoms.index', navigate: true);
        } else {
            $this->validate([
                'code' => 'required|string|max:10|unique:symptoms,code',
                'name' => 'required|string|max:180',
                'question' => 'required|string',
            ]);

            $createAction->execute([
                'code' => $this->code,
                'name' => $this->name,
                'description' => $this->description ?: null,
                'question' => $this->question,
                'is_red_flag' => $this->isRedFlag,
            ]);

            $this->redirectRoute('admin.symptoms.index', navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.admin.symptom-form', [
            'symptom' => $this->symptom,
        ]);
    }
}
