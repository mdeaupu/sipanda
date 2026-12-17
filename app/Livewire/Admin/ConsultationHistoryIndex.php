<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Consultation;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ConsultationHistoryIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function render()
    {
        $consultations = Consultation::where('status', 'completed')
            ->with(['diagnosisResults.disease', 'consultationSymptoms.symptom'])
            ->where(function ($q) {
                if ($this->search !== '') {
                    $q->where('public_id', 'like', '%'.$this->search.'%')
                        ->orWhere('display_name', 'like', '%'.$this->search.'%');
                }
            })
            ->orderBy('consulted_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.consultation-history-index', [
            'consultations' => $consultations,
        ]);
    }
}
