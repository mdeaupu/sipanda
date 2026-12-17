<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Consultation;
use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'totalDiseases' => Disease::where('is_active', true)->count(),
            'totalSymptoms' => Symptom::where('is_active', true)->count(),
            'totalCfRules' => DiseaseSymptomRule::where('is_active', true)->count(),
            'totalConsultations' => Consultation::where('status', 'completed')->count(),
        ]);
    }
}
