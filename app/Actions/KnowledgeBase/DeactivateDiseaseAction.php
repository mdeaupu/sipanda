<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\Disease;
use Illuminate\Support\Facades\DB;

readonly class DeactivateDiseaseAction
{
    public function execute(Disease $disease): Disease
    {
        return DB::transaction(function () use ($disease) {
            $disease->update(['is_active' => false]);

            return $disease;
        });
    }
}
