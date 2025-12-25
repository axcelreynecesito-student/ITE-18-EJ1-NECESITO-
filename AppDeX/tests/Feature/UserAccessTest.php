<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_can_create_room()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/rooms', [
                'room_number' => '501',
                'monthly_rent' => 6000,
                'capacity' => 2,
                'notes' => 'User Created Room',
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('rooms', ['room_number' => '501']);
    }
}
