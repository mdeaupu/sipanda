<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Consultation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConsultationFactory extends Factory
{
    protected $model = Consultation::class;

    public function definition(): array
    {
        return [
            'public_id' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => null,
            'session_token_hash' => hash('sha256', \Illuminate\Support\Str::random(48)),
            'display_name' => fake()->optional()->name(),
            'age' => fake()->optional()->numberBetween(1, 100),
            'status' => 'draft',
            'knowledge_base_snapshot' => null,
            'consulted_at' => null,
        ];
    }
}
