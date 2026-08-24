<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthAndBooksApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_a_jwt_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ana Torres',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email'],
            ])
            ->assertJsonPath('user.email', 'ana@example.com');
    }

    public function test_user_can_login_and_fetch_own_profile(): void
    {
        User::factory()->create([
            'email' => 'juan@example.com',
            'password' => 'password123',
        ]);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'juan@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token']);

        $token = $loginResponse->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('email', 'juan@example.com');
    }

    public function test_authenticated_user_can_manage_books(): void
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/books', [
                'title' => 'Laravel de cero a experto',
                'author' => 'David R.',
                'isbn' => '9781234567890',
                'available_copies' => 3,
            ])
            ->assertStatus(201)
            ->assertJsonPath('title', 'Laravel de cero a experto');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/books')
            ->assertStatus(200)
            ->assertJsonCount(1);

        $book = Book::first();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/books/'.$book->id, [
                'title' => 'Laravel para APIs',
                'author' => 'David R.',
                'isbn' => '9781234567891',
                'available_copies' => 5,
            ])
            ->assertStatus(200)
            ->assertJsonPath('title', 'Laravel para APIs');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/books/'.$book->id)
            ->assertStatus(200)
            ->assertJsonPath('message', 'Book deleted successfully');
    }
}
