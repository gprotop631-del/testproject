<?php

namespace Database\Factories;

use App\Models\Joke;
use Illuminate\Database\Eloquent\Factories\Factory;

class JokeFactory extends Factory
{
    protected $model = Joke::class;

    public function definition(): array
    {
        return [
            'external_id' => fake()->unique()->randomNumber(),
            'type' => 'general',
            'setup' => fake()->sentence(),
            'punchline' => fake()->sentence(),
        ];
    }
}
