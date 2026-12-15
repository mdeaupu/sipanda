<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DiseaseSymptomRule;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiseaseSymptomRuleFactory extends Factory
{
    protected $model = DiseaseSymptomRule::class;

    public function definition(): array
    {
        return [
            'cf_rule' => fake()->randomElement([-1.0, -0.8, -0.6, -0.4, 0.0, 0.4, 0.6, 0.8, 1.0]),
            'source_note' => '051216_UPDATE_RULEBASE',
            'is_active' => true,
        ];
    }
}
