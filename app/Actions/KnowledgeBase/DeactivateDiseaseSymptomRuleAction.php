<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\DiseaseSymptomRule;
use Illuminate\Support\Facades\DB;

readonly class DeactivateDiseaseSymptomRuleAction
{
    public function execute(DiseaseSymptomRule $rule): DiseaseSymptomRule
    {
        return DB::transaction(function () use ($rule) {
            $rule->update(['is_active' => false]);

            return $rule;
        });
    }
}
