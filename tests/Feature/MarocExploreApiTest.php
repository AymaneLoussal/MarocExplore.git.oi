<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarocExploreApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed base data
        $this->artisan('db:seed', ['--class' => 'DatabaseSeeder']);
    }

    /** @test */
    public function can_register_user()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success' => true,
                'data' => ['token', 'user']
            ]);
    }

    /** @test */
    public function can_login_user()
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'user@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success' => true, 'data' => ['token']]);
    }

    /** @test */
    public function can_create_read_update_delete_itinerary()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        // CREATE
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/itineraries', [
                'title' => 'Test Morocco Trip',
                'category' => 'Adventure',
                'duration' => 7,
                'image' => 'https://example.com/image.jpg'
            ]);

        $response->assertStatus(201);
        $itineraryId = $response->json('data.id');

        // READ
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/itineraries/{$itineraryId}")
            ->assertStatus(200)
            ->assertJson(['data.id' => $itineraryId]);

        // UPDATE
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/itineraries/{$itineraryId}", [
                'title' => 'Updated Trip'
            ]);

        $response->assertStatus(200)
            ->assertJson(['data.title' => 'Updated Trip']);

        // DELETE
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/itineraries/{$itineraryId}")
            ->assertStatus(200);
    }

    /** @test */
    public function can_manage_destinations()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $itinerary = Itinerary::factory()->create(['user_id' => $user->id]);

        // Create first destination
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/itineraries/{$itinerary->id}/destinations", [
                'name' => 'Marrakech',
                'lodging' => 'Riad Dar Bounouar'
            ]);

        $response->assertStatus(422); // Less than 2 destinations

        // Create second destination
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/itineraries/{$itinerary->id}/destinations", [
                'name' => 'Casablanca',
            ]);

        // Now create should work (2 destinations exist)
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/itineraries/{$itinerary->id}/destinations", [
                'name' => 'Fes'
            ])->assertStatus(201);

        $destinationId = $response->json('data.id');

        // Cannot delete (would leave < 2)
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/itineraries/{$itinerary->id}/destinations/{$destinationId}")
            ->assertStatus(422);
    }

    /** @test */
    public function can_manage_favorites()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $itinerary = Itinerary::factory()->create();

        // Add favorite
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/favorites/{$itinerary->id}");

        $response->assertStatus(201);

        // Duplicate fails
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/favorites/{$itinerary->id}")
            ->assertStatus(409);

        // Remove works
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/favorites/{$itinerary->id}")
            ->assertStatus(200);

        // List favorites
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/favorites')
            ->assertStatus(200);
    }

    /** @test */
    public function search_and_filtering_works()
    {
        Itinerary::factory()->create(['title' => 'Atlas Adventure', 'category' => 'mountain']);
        Itinerary::factory()->create(['title' => 'Beach Trip', 'category' => 'plage', 'duration' => 3]);

        // Keyword search
        $response = $this->getJson('/api/itineraries?keyword=atlas');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Category filter
        $response = $this->getJson('/api/itineraries?category=plage');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Duration filter
        $response = $this->getJson('/api/itineraries?duration=3');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}

