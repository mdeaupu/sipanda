<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\CreateDiseaseAction;
use App\Actions\KnowledgeBase\UpdateDiseaseAction;
use App\Models\Disease;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.app')]
class DiseaseForm extends Component
{
    public ?Disease $disease = null;

    public bool $isEdit = false;

    #[Validate('required|string|max:10|unique:diseases,code')]
    public string $code = '';

    #[Validate('required|string|max:180')]
    public string $name = '';

    public string $affectedPart = '';

    public string $causes = '';

    public string $description = '';

    public string $generalHandling = '';

    #[Validate('nullable|in:rendu,sedang,tinggi')]
    public ?string $urgencyLevel = null;

    public bool $isActive = true;

    public bool $isRedFlag = false;

    public function mount(?int $diseaseId = null): void
    {
        if ($diseaseId) {
            $this->disease = Disease::findOrFail($diseaseId);
            $this->isEdit = true;
            $this->code = $this->disease->code;
            $this->name = $this->disease->name;
            $this->affectedPart = $this->disease->affected_part ?? '';
            $this->causes = $this->disease->causes ?? '';
            $this->description = $this->disease->description ?? '';
            $this->generalHandling = $this->disease->general_handling ?? '';
            $this->urgencyLevel = $this->disease->urgency_level;
            $this->isActive = (bool) $this->disease->is_active;
            $this->isRedFlag = (bool) $this->disease->is_red_flag;
        }
    }

    public function updatedCode($value): void
    {
        if ($this->isEdit && $this->disease) {
            $this->validateOnly('code', ['code' => 'required|string|max:10|unique:diseases,code,'.$this->disease->id]);
        } else {
            $this->validateOnly('code', ['code' => 'required|string|max:10|unique:diseases,code']);
        }
    }

    public function save(CreateDiseaseAction $createAction, UpdateDiseaseAction $updateAction): void
    {
        if ($this->isEdit) {
            $this->validate([
                'code' => 'required|string|max:10|unique:diseases,code,'.$this->disease->id,
                'name' => 'required|string|max:180',
                'urgencyLevel' => 'nullable|in:rendu,sedang,tinggi',
            ]);

            $updateAction->execute($this->disease, [
                'name' => $this->name,
                'affected_part' => $this->affectedPart ?: null,
                'causes' => $this->causes ?: null,
                'description' => $this->description ?: null,
                'general_handling' => $this->generalHandling ?: null,
                'urgency_level' => $this->urgencyLevel,
                'is_active' => $this->isActive,
                'is_red_flag' => $this->isRedFlag,
            ]);

            $this->redirectRoute('admin.diseases.index', navigate: true);
        } else {
            $this->validate([
                'code' => 'required|string|max:10|unique:diseases,code',
                'name' => 'required|string|max:180',
                'urgencyLevel' => 'nullable|in:rendu,sedang,tinggi',
            ]);

            $createAction->execute([
                'code' => $this->code,
                'name' => $this->name,
                'affected_part' => $this->affectedPart ?: null,
                'causes' => $this->causes ?: null,
                'description' => $this->description ?: null,
                'general_handling' => $this->generalHandling ?: null,
                'urgency_level' => $this->urgencyLevel,
                'is_red_flag' => $this->isRedFlag,
            ]);

            $this->redirectRoute('admin.diseases.index', navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.admin.disease-form', [
            'disease' => $this->disease,
        ]);
    }
}
