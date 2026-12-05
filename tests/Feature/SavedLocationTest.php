<?php

namespace Tests\Feature;

use App\Models\SavedLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_saved_locations_endpoints(): void
    {
        $this->getJson('/api/saved-locations')->assertUnauthorized();
        $this->postJson('/api/saved-locations', [
            'city_name' => 'Manila',
            'country' => 'Philippines',
            'latitude' => 14.5995,
            'longitude' => 120.9842,
        ])->assertUnauthorized();
        $this->deleteJson('/api/saved-locations/1')->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_list_and_delete_saved_locations(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->postJson('/api/saved-locations', [
            'city_name' => 'Tokyo',
            'country' => 'Japan',
            'latitude' => 35.6895,
            'longitude' => 139.6917,
            'timezone' => 'Asia/Tokyo',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('city_name', 'Tokyo')
            ->assertJsonPath('timezone', 'Asia/Tokyo')
            ->assertJsonPath('order', 1);

        $locationId = $createResponse->json('id');

        $this->actingAs($user)->getJson('/api/saved-locations')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $locationId);

        $this->actingAs($user)->deleteJson("/api/saved-locations/{$locationId}")
            ->assertOk();

        $this->assertDatabaseMissing('saved_locations', ['id' => $locationId]);
    }

    public function test_user_cannot_save_more_than_ten_locations(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 10; $i++) {
            SavedLocation::create([
                'user_id' => $user->id,
                'city_name' => "City {$i}",
                'country' => 'Country',
                'latitude' => $i,
                'longitude' => $i,
                'order' => $i,
            ]);
        }

        $this->actingAs($user)->postJson('/api/saved-locations', [
            'city_name' => 'City 11',
            'country' => 'Country',
            'latitude' => 25.0,
            'longitude' => 25.0,
        ])->assertStatus(422)
            ->assertJsonPath('message', 'Maximum of 10 saved locations reached.');

        $this->assertSame(10, $user->savedLocations()->count());
    }

    public function test_duplicate_coordinates_are_rejected(): void
    {
        $user = User::factory()->create();

        $payload = [
            'city_name' => 'Daraga',
            'country' => 'Philippines',
            'latitude' => 13.1575,
            'longitude' => 123.6978,
            'timezone' => 'Asia/Manila',
        ];

        $this->actingAs($user)->postJson('/api/saved-locations', $payload)->assertCreated();

        $this->actingAs($user)->postJson('/api/saved-locations', $payload)
            ->assertStatus(422)
            ->assertJsonPath('message', 'Location already saved.');
    }

    public function test_out_of_range_coordinates_and_invalid_timezone_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/saved-locations', [
            'city_name' => 'Nowhere',
            'country' => '',
            'latitude' => 95.0,
            'longitude' => -185.0,
            'timezone' => 'Invalid/Zone',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['latitude', 'longitude', 'timezone']);
    }

    public function test_user_cannot_delete_another_users_saved_location(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $location = SavedLocation::create([
            'user_id' => $owner->id,
            'city_name' => 'Manila',
            'country' => 'Philippines',
            'latitude' => 14.5995,
            'longitude' => 120.9842,
            'order' => 1,
        ]);

        $this->actingAs($otherUser)
            ->deleteJson("/api/saved-locations/{$location->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('saved_locations', ['id' => $location->id]);
    }
}
