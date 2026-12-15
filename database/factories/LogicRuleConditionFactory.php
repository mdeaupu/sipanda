<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\LogicRuleCondition;
use Illuminate\Database\Eloquent\Factories\Factory;

class LogicRuleConditionFactory extends Factory
{
    protected $model = LogicRuleCondition::class;

    public function definition(): array
    {
        return [
            'position' => 1,
            'operator' => 'AND',
        ];
    }
}
