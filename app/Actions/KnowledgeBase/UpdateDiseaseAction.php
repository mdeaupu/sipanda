<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Disease;
use Illuminate\Support\Facades\DB;

readonly class UpdateDiseaseAction
{
    public function execute(Disease $disease, array $data): Disease
    {
        return DB::transaction(function () use ($disease, $data) {
            $disease->update([
                'name' => $data['name'],
                'affected_part' => $data['affected_part'] ?? null,
                'causes' => $data['causes'] ?? null,
                'description' => $data['description'] ?? null,
                'general_handling' => $data['general_handling'] ?? null,
                'urgency_level' => $data['urgency_level'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? true),
                'is_red_flag' => (bool) ($data['is_red_flag'] ?? false),
            ]);

            return $disease;
        });
    }
}
