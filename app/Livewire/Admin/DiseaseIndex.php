<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\DeactivateDiseaseAction;
use App\Models\Disease;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class DiseaseIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $deletingId = null;

    public function render()
    {
        $diseases = Disease::where(function ($q) {
            if ($this->search !== '') {
                $q->where('code', 'like', '%'.$this->search.'%')
                    ->orWhere('name', 'like', '%'.$this->search.'%');
            }
        })->orderBy('code')->paginate(10);

        return view('livewire.admin.disease-index', [
            'diseases' => $diseases,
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

    public function delete(DeactivateDiseaseAction $action): void
    {
        $disease = Disease::find($this->deletingId);
        if ($disease) {
            try {
                $action->execute($disease);
            } catch (\Throwable $e) {
                Log::error('Gagal menonaktifkan penyakit: '.$e->getMessage(), [
                    'disease_id' => $disease->id,
                    'exception' => get_class($e),
                ]);
                $this->addError('deletingId', 'Gagal menonaktifkan penyakit. Mohon coba lagi.');
            }
        }
        $this->deletingId = null;
        $this->redirect(request()->header('referer'), navigate: true);
    }
}
