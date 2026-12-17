<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Symptom;
use Illuminate\Support\Facades\DB;

readonly class CreateSymptomAction
{
    public function execute(array $data): Symptom
    {
        return DB::transaction(function () use ($data) {
            return Symptom::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'question' => $data['question'],
                'is_active' => true,
                'is_red_flag' => (bool) ($data['is_red_flag'] ?? false),
            ]);
        });
    }
}
