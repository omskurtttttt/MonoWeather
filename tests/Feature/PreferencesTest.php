<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreferencesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_update_preferences(): void
    {
        $this->patch('/profile/preferences', [
            'theme' => 'dark',
            'tempUnit' => 'fahrenheit',
            'windUnit' => 'mph',
            'precipUnit' => 'inch',
            'timeFormat' => '12h',
        ])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_update_preferences(): void
    {
        $user = User::factory()->create();

        $payload = [
            'theme' => 'dark',
            'tempUnit' => 'fahrenheit',
            'windUnit' => 'knots',
            'precipUnit' => 'inch',
            'timeFormat' => '12h',
        ];

        $this->actingAs($user)
            ->from('/settings')
            ->patch('/profile/preferences', $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect('/settings');

        $this->assertSame($payload, $user->fresh()->preferences);
    }

    public function test_preferences_update_validates_allowed_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patchJson('/profile/preferences', [
                'theme' => 'neon',
                'tempUnit' => 'kelvin',
                'windUnit' => 'mach',
                'precipUnit' => 'cm',
                'timeFormat' => '36h',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['theme', 'tempUnit', 'windUnit', 'precipUnit', 'timeFormat']);
    }
}
