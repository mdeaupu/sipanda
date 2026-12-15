<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Disease;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiseaseFactory extends Factory
{
    protected $model = Disease::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('P??'),
            'name' => fake()->unique()->words(3, true),
            'affected_part' => fake()->sentence(),
            'causes' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'general_handling' => fake()->sentence(),
            'urgency_level' => fake()->randomElement(['rendu', 'sedang', 'tinggi']),
            'is_active' => true,
            'is_red_flag' => false,
        ];
    }
}
