<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Http::preventStrayRequests();
    }

    public function test_search_validates_query_length(): void
    {
        Http::fake();

        $this->getJson('/api/search')
            ->assertStatus(422)
            ->assertJsonValidationErrors('q');

        $this->getJson('/api/search?q=a')
            ->assertStatus(422)
            ->assertJsonValidationErrors('q');

        Http::assertNothingSent();
    }

    public function test_search_returns_formatted_geocoding_results(): void
    {
        Http::fake([
            'geocoding-api.open-meteo.com/*' => Http::response([
                'results' => [
                    [
                        'id' => 1701668,
                        'name' => 'Manila',
                        'latitude' => 14.599512,
                        'longitude' => 120.984222,
                        'country' => 'Philippines',
                        'admin1' => 'Metro Manila',
                        'timezone' => 'Asia/Manila',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/search?q=Manila');

        $response->assertOk()
            ->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0', [
                'id' => 1701668,
                'name' => 'Manila',
                'latitude' => 14.5995,
                'longitude' => 120.9842,
                'country' => 'Philippines',
                'admin1' => 'Metro Manila',
                'timezone' => 'Asia/Manila',
            ]);
    }

    public function test_search_endpoint_is_rate_limited_after_thirty_requests(): void
    {
        Http::fake([
            'geocoding-api.open-meteo.com/*' => Http::response(['results' => []], 200),
        ]);

        for ($i = 0; $i < 30; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.42'])
                ->getJson('/api/search?q=Tokyo')
                ->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.42'])
            ->getJson('/api/search?q=Tokyo')
            ->assertStatus(429);
    }
}
