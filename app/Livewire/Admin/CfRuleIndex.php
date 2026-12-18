<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\DeactivateDiseaseSymptomRuleAction;
use App\Models\DiseaseSymptomRule;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class CfRuleIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $deletingId = null;

    public function render()
    {
        $rules = DiseaseSymptomRule::with(['disease', 'symptom'])
            ->where(function ($q) {
                if ($this->search !== '') {
                    $q->whereHas('disease', function ($d) {
                        $d->where('code', 'like', '%'.$this->search.'%')
                            ->orWhere('name', 'like', '%'.$this->search.'%');
                    })->orWhereHas('symptom', function ($s) {
                        $s->where('code', 'like', '%'.$this->search.'%')
                            ->orWhere('name', 'like', '%'.$this->search.'%');
                    });
                }
            })
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.admin.cf-rule-index', [
            'rules' => $rules,
        ]);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(DeactivateDiseaseSymptomRuleAction $action): void
    {
        $rule = DiseaseSymptomRule::find($this->deletingId);
        if ($rule) {
            try {
                $action->execute($rule);
            } catch (\Throwable $e) {
                Log::error('Gagal menonaktifkan aturan CF: '.$e->getMessage(), [
                    'rule_id' => $rule->id,
                    'exception' => get_class($e),
                ]);
                $this->addError('deletingId', 'Gagal menonaktifkan aturan CF. Mohon coba lagi.');
            }
        }
        $this->deletingId = null;
        $this->redirect(request()->header('referer'), navigate: true);
    }
}
