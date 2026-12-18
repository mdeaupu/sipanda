<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Actions\Consultation\StartConsultationAction;
use App\Actions\Consultation\SubmitConsultationAction;
use App\Models\Symptom;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;

class ConsultationForm extends Component
{
    public ?string $layout = null;

    public string $publicId = '';

    public string $rawToken = '';

    public string $displayName = '';

    public ?int $age = null;

    public array $selectedSymptoms = [];

    public string $cfUser = '0.0';

    public int $symptomToEdit = 0;

    public bool $isSubmitting = false;

    public string $errorMessage = '';

    public string $successMessage = '';

    public string $searchQuery = '';

    public array $cfScale = [
        ['value' => '0.0', 'label' => 'Tidak tahu'],
        ['value' => '0.4', 'label' => 'Mungkin'],
        ['value' => '0.6', 'label' => 'Kemungkinan besar'],
        ['value' => '0.8', 'label' => 'Hampir pasti'],
        ['value' => '1.0', 'label' => 'Pasti'],
    ];

    public function mount(StartConsultationAction $startAction): void
    {
        $consultation = $startAction->execute();
        $this->publicId = $consultation->public_id;
        $this->rawToken = session('consultation_token_'.$consultation->public_id) ?? '';
    }

    public function updatedSearchQuery(): void
    {
        $this->resetPage();
    }

    public function toggleSymptom(int $symptomId): void
    {
        if (isset($this->selectedSymptoms[$symptomId])) {
            unset($this->selectedSymptoms[$symptomId]);
        } else {
            $this->selectedSymptoms[$symptomId] = (float) $this->cfUser;
            $this->symptomToEdit = $symptomId;
        }
    }

    public function updateCfUser(int $symptomId, string $value): void
    {
        $this->selectedSymptoms[$symptomId] = (float) $value;
        $this->symptomToEdit = 0;
    }

    public function removeSymptom(int $symptomId): void
    {
        unset($this->selectedSymptoms[$symptomId]);
    }

    public function submit(SubmitConsultationAction $submitAction): void
    {
        $this->isSubmitting = true;
        $this->errorMessage = '';
        $this->successMessage = '';

        try {
            $symptoms = array_map(
                fn ($symptomId, $cfUser) => ['symptom_id' => $symptomId, 'cf_user' => (float) $cfUser],
                array_keys($this->selectedSymptoms),
                array_values($this->selectedSymptoms)
            );

            $result = $submitAction->execute(
                [
                    'display_name' => $this->displayName,
                    'age' => $this->age,
                    'symptoms' => $symptoms,
                ],
                $this->publicId,
                $this->rawToken
            );

            $this->successMessage = 'Konsultasi selesai.';
            $this->isSubmitting = false;

            $this->redirectRoute(
                'consultation.result',
                ['publicId' => $this->publicId],
                ['token' => $this->rawToken],
                true, // absolute
                true // navigate
            );
        } catch (QueryException $e) {
            $this->isSubmitting = false;
            $errorRef = Str::upper(Str::random(6));
            Log::error('QueryException saat submit konsultasi [ref: '.$errorRef.']: '.$e->getMessage(), [
                'public_id' => $this->publicId,
                'error_ref' => $errorRef,
                'exception' => get_class($e),
            ]);
            $this->errorMessage = 'Gagal menyimpan gejala konsultasi (ref: '.$errorRef.'). Mohon coba lagi.';
        } catch (\Throwable $e) {
            $this->isSubmitting = false;
            $errorRef = Str::upper(Str::random(6));
            Log::error('Throwable saat submit konsultasi [ref: '.$errorRef.']: '.$e->getMessage(), [
                'public_id' => $this->publicId,
                'error_ref' => $errorRef,
                'exception' => get_class($e),
            ]);
            $this->errorMessage = 'Terjadi kesalahan saat memproses konsultasi (ref: '.$errorRef.').';
        }
    }

    public function getActiveSymptomsProperty(): array
    {
        $query = Symptom::where('is_active', true);

        if ($this->searchQuery !== '') {
            $query->where(function ($q) {
                $q->where('code', 'like', '%'.$this->searchQuery.'%')
                    ->orWhere('name', 'like', '%'.$this->searchQuery.'%')
                    ->orWhere('question', 'like', '%'.$this->searchQuery.'%');
            });
        }

        return $query->orderBy('code')->get()->map(fn ($s) => [
            'id' => $s->id,
            'code' => $s->code,
            'name' => $s->name,
            'question' => $s->question,
            'is_selected' => isset($this->selectedSymptoms[$s->id]),
            'cf_user' => $this->selectedSymptoms[$s->id] ?? '0.0',
            'is_red_flag' => $s->is_red_flag,
        ])->toArray();
    }

    public function getSelectedCountProperty(): int
    {
        return count(array_filter($this->selectedSymptoms, fn ($v) => $v > 0.0));
    }

    public function render()
    {
        return view('livewire.public.consultation-form', [
            'symptoms' => $this->activeSymptoms,
        ]);
    }
}
