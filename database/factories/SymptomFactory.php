<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Symptom;
use Illuminate\Database\Eloquent\Factories\Factory;

class SymptomFactory extends Factory
{
    protected $model = Symptom::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('G??'),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'question' => fake()->sentence(),
            'is_active' => true,
            'is_red_flag' => false,
        ];
    }
}
