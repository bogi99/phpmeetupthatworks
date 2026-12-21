<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Taylor Otwell',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'taylor@example.com']);
    }

    public function test_guest_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_authenticated_username_links_to_profile(): void
    {
        $user = User::factory()->create(['name' => 'Taylor Otwell']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Taylor Otwell')
            ->assertSee(route('profile'));

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Taylor Otwell')
            ->assertSee($user->email);
    }

    public function test_pages_render_replaceable_secondary_menus(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Welcome menu')
            ->assertSee('Option 1')
            ->assertSee('Option 2')
            ->assertSee('Option 3');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Profile menu')
            ->assertSee('Option 1')
            ->assertSee('Option 2')
            ->assertSee('Option 3');
    }
}
