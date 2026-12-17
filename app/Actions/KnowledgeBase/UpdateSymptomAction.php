<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Symptom;
use Illuminate\Support\Facades\DB;

readonly class UpdateSymptomAction
{
    public function execute(Symptom $symptom, array $data): Symptom
    {
        return DB::transaction(function () use ($symptom, $data) {
            $symptom->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'question' => $data['question'],
                'is_active' => (bool) ($data['is_active'] ?? true),
                'is_red_flag' => (bool) ($data['is_red_flag'] ?? false),
            ]);

            return $symptom;
        });
    }
}
