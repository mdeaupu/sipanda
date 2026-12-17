<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Models\DiseaseSymptomRule;
use App\Models\Symptom;

readonly class EvidenceProcessor
{
    public const array ALLOWED_CF_USER = [0.0, 0.4, 0.6, 0.8, 1.0];

    /**
     * @param  array{ symptom_id: int, cf_user: float }[]  $rawEvidence
     * @return list<array{symptom: Symptom, cf_user: float, cf_rule: float, evidence_type: string}>
     */
    public function process(array $rawEvidence): array
    {
        $evidence = [];

        foreach ($rawEvidence as $item) {
            $symptom = Symptom::find($item['symptom_id']);
            if (! $symptom || ! $symptom->is_active) {
                continue;
            }

            $cfUser = (float) $item['cf_user'];
            if (! in_array($cfUser, self::ALLOWED_CF_USER, true)) {
                continue;
            }

            // CF_User 0.0 diabaikan sebagai non-evidence
            if ($cfUser === 0.0) {
                continue;
            }

            $rules = DiseaseSymptomRule::where('symptom_id', $symptom->id)
                ->where('is_active', true)
                ->with('disease')
                ->get();

            foreach ($rules as $rule) {
                $evidence[] = [
                    'symptom' => $symptom,
                    'cf_user' => $cfUser,
                    'cf_rule' => (float) $rule->cf_rule,
                    'evidence_type' => $rule->cf_rule < 0 ? 'opposing' : 'supporting',
                    'disease_id' => $rule->disease_id,
                ];
            }
        }

        // Urutan deterministik: symptom.code ASC, lalu id ASC
        usort($evidence, function (array $a, array $b): int {
            $codeCmp = strcmp($a['symptom']->code, $b['symptom']->code);
            if ($codeCmp !== 0) {
                return $codeCmp;
            }

            return $a['symptom']->id <=> $b['symptom']->id;
        });

        return $evidence;
    }
}
