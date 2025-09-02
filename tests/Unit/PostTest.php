<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
class PostTest extends \PHPUnit\Framework\TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;
    public function test_example(): void
    {

        $this->assertTrue(true);
    }

    /** @test */
    public function user_can_create_post()
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/posts', [
                'title' => 'Test Title',
                'body' => 'Test Body',
            ]);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('posts', ['title' => 'Test Title']);
    }

}
