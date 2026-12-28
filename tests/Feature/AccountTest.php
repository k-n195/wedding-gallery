<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_as_a_client(): void
    {
        $response = $this->post('/register', $this->registrationForm());

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', ['email' => 'sara@example.com', 'role' => 'client']);
    }

    public function test_a_visitor_cannot_register_as_the_photographer(): void
    {
        $this->post('/register', [...$this->registrationForm(), 'role' => 'photographer']);

        $this->assertDatabaseHas('users', ['email' => 'sara@example.com', 'role' => 'client']);
    }

    public function test_an_email_can_only_be_registered_once(): void
    {
        User::factory()->create(['email' => 'sara@example.com']);

        $response = $this->post('/register', $this->registrationForm());

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_a_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_a_visitor_is_sent_to_login_from_private_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_a_client_cannot_open_the_photographer_area(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)->get('/admin')->assertForbidden();
    }

    public function test_the_photographer_can_open_the_photographer_area(): void
    {
        $photographer = User::factory()->create(['role' => 'photographer']);

        $this->actingAs($photographer)->get('/admin')->assertOk();
    }

    private function registrationForm(): array
    {
        return [
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ];
    }
}
