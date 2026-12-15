<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Models\LogicRule;
use App\Models\LogicRuleCondition;
use App\Models\Symptom;

readonly class RuleEvaluator
{
    /**
     * @param array<int> $selectedSymptomIds
     * @return list<array{rule_code: string, rule_type: string, matched: bool, trace: array}>
     */
    public function evaluate(array $selectedSymptomIds): array
    {
        $symptomSet = array_flip($selectedSymptomIds);
        $rules = LogicRule::where('is_active', true)->with('conditions')->get();

        $trace = [];
        foreach ($rules as $rule) {
            $matched = true;
            $antecedents = [];

            foreach ($rule->conditions as $condition) {
                $antecedents[] = [
                    'symptom_code' => $condition->symptom->code,
                    'position' => $condition->position,
                    'operator' => $condition->operator,
                ];

                if (! isset($symptomSet[$condition->symptom_id])) {
                    $matched = false;
                }
            }

            $trace[] = [
                'rule_code' => $rule->rule_code,
                'rule_type' => $rule->rule_type,
                'matched' => $matched,
                'trace' => [
                    'antecedents' => $antecedents,
                    'consequent_is_negated' => $rule->consequent_is_negated,
                    'cf_rule' => $rule->cf_rule ?? null,
                ],
            ];
        }

        return $trace;
    }
}
