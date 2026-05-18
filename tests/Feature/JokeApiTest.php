<?php

namespace Tests\Feature;

use App\Models\Joke;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JokeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_jokes_endpoint_returns_json(): void
    {
        Joke::factory()->create([
            'external_id' => 1,
            'setup' => 'Why did the chicken cross the road?',
            'punchline' => 'To get to the other side.',
        ]);

        $response = $this->getJson('/api/jokes');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'setup' => 'Why did the chicken cross the road?',
            ]);
    }
}
