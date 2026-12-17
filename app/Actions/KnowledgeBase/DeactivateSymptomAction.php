<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Symptom;
use Illuminate\Support\Facades\DB;

readonly class DeactivateSymptomAction
{
    public function execute(Symptom $symptom): Symptom
    {
        return DB::transaction(function () use ($symptom) {
            $symptom->update(['is_active' => false]);

            return $symptom;
        });
    }
}
