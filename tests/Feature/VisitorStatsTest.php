<?php

namespace Tests\Feature;

use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_visit_store_returns_success(): void
    {
        $response = $this->postJson('/api/visit', [
            'ip' => '127.0.0.1',
            'city' => 'Moscow',
            'device' => 'Desktop',
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_stats_endpoint_returns_data(): void
    {
        Visitor::create([
            'ip' => '127.0.0.1',
            'city' => 'Moscow',
            'device' => 'Desktop',
            'visited_at' => now(),
        ]);

        $response = $this->getJson('/api/visit/stats');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'hourly',
                'cities',
                'total',
                'unique_ips',
            ]);
    }
}
