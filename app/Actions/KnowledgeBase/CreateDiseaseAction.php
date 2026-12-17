<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Disease;
use Illuminate\Support\Facades\DB;

readonly class CreateDiseaseAction
{
    public function execute(array $data): Disease
    {
        return DB::transaction(function () use ($data) {
            return Disease::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'affected_part' => $data['affected_part'] ?? null,
                'causes' => $data['causes'] ?? null,
                'description' => $data['description'] ?? null,
                'general_handling' => $data['general_handling'] ?? null,
                'urgency_level' => $data['urgency_level'] ?? null,
                'is_active' => true,
                'is_red_flag' => (bool) ($data['is_red_flag'] ?? false),
            ]);
        });
    }
}
