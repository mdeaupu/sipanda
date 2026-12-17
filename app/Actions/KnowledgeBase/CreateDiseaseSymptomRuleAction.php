<?php

declare(strict_types=1);

namespace App\Actions\KnowledgeBase;

use App\Models\DiseaseSymptomRule;
use Illuminate\Support\Facades\DB;

readonly class CreateDiseaseSymptomRuleAction
{
    public function execute(array $data): DiseaseSymptomRule
    {
        $cfRule = (float) $data['cf_rule'];

        if ($cfRule < -1.0 || $cfRule > 1.0) {
            throw new \InvalidArgumentException('Nilai CF Rule harus berada dalam rentang -1.0 sampai 1.0.');
        }

        return DB::transaction(function () use ($data, $cfRule) {
            return DiseaseSymptomRule::create([
                'disease_id' => $data['disease_id'],
                'symptom_id' => $data['symptom_id'],
                'cf_rule' => $cfRule,
                'source_note' => $data['source_note'] ?? null,
                'is_active' => true,
            ]);
        });
    }
}
