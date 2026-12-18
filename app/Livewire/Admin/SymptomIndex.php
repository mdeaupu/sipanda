<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\DeactivateSymptomAction;
use App\Models\Symptom;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class SymptomIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $deletingId = null;

    public function render()
    {
        $symptoms = Symptom::where(function ($q) {
            if ($this->search !== '') {
                $q->where('code', 'like', '%'.$this->search.'%')
                    ->orWhere('name', 'like', '%'.$this->search.'%');
            }
        })->orderBy('code')->paginate(10);

        return view('livewire.admin.symptom-index', [
            'symptoms' => $symptoms,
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

    public function delete(DeactivateSymptomAction $action): void
    {
        $symptom = Symptom::find($this->deletingId);
        if ($symptom) {
            try {
                $action->execute($symptom);
            } catch (\Throwable $e) {
                Log::error('Gagal menonaktifkan gejala: '.$e->getMessage(), [
                    'symptom_id' => $symptom->id,
                    'exception' => get_class($e),
                ]);
                $this->addError('deletingId', 'Gagal menonaktifkan gejala. Mohon coba lagi.');
            }
        }
        $this->deletingId = null;
        $this->redirect(request()->header('referer'), navigate: true);
    }
}
