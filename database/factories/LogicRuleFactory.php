<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\LogicRule;
use Illuminate\Database\Eloquent\Factories\Factory;

class LogicRuleFactory extends Factory
{
    protected $model = LogicRule::class;

    public function definition(): array
    {
        return [
            'rule_code' => fake()->unique()->bothify('R??'),
            'rule_type' => fake()->randomElement(['diagnosis', 'rejection']),
            'consequent_is_negated' => false,
            'cf_rule' => null,
            'description' => null,
            'source_reference' => '051216_UPDATE_RULEBASE',
            'is_active' => true,
        ];
    }
}
