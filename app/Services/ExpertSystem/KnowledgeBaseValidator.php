<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Models\Disease;
use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;

readonly class KnowledgeBaseValidator
{
    public function validateUniqueCodes(): array
    {
        $errors = [];

        $diseaseCodes = Disease::pluck('code')->toArray();
        if (count($diseaseCodes) !== count(array_unique($diseaseCodes))) {
            $errors[] = 'Kode penyakit tidak unik.';
        }

        $symptomCodes = Symptom::pluck('code')->toArray();
        if (count($symptomCodes) !== count(array_unique($symptomCodes))) {
            $errors[] = 'Kode gejala tidak unik.';
        }

        return $errors;
    }

    public function validateCfRuleRange(): array
    {
        $errors = [];

        $invalid = DiseaseSymptomRule::where('cf_rule', '<', -1.0)
            ->orWhere('cf_rule', '>', 1.0)
            ->get();

        foreach ($invalid as $rule) {
            $errors[] = sprintf(
                'CF Rule %.3f di luar rentang [-1.0, 1.0] untuk pasangan (%s, %s).',
                $rule->cf_rule,
                $rule->disease->code,
                $rule->symptom->code
            );
        }

        return $errors;
    }

    public function validateNoDuplicatePairs(): array
    {
        $errors = [];

        $duplicates = DiseaseSymptomRule::selectRaw('disease_id, symptom_id, COUNT(*) as cnt')
            ->groupBy('disease_id', 'symptom_id')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($duplicates as $dup) {
            $rule = DiseaseSymptomRule::where('disease_id', $dup->disease_id)
                ->where('symptom_id', $dup->symptom_id)
                ->first();

            if ($rule) {
                $errors[] = sprintf(
                    'Pasangan duplikasi (disease_id=%d, symptom_id=%d) ditemukan: %s -> %s.',
                    $dup->disease_id,
                    $dup->symptom_id,
                    $rule->disease->code,
                    $rule->symptom->code
                );
            }
        }

        return $errors;
    }

    public function validateAll(): array
    {
        return array_merge(
            $this->validateUniqueCodes(),
            $this->validateCfRuleRange(),
            $this->validateNoDuplicatePairs()
        );
    }

    public function isValid(): bool
    {
        return count($this->validateAll()) === 0;
    }
}
