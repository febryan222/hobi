<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee("I'm not a robot", false);
    }

    public function test_admins_can_authenticate_using_the_login_screen(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/login');
        $token = session('login_captcha_token');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'not_robot' => '1',
            'captcha_token' => $token,
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_non_admin_users_cannot_login(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->get('/login');
        $token = session('login_captcha_token');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'not_robot' => '1',
            'captcha_token' => $token,
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_login_requires_not_robot_verification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/login');
        $token = session('login_captcha_token');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'captcha_token' => $token,
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('not_robot');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/login');
        $token = session('login_captcha_token');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
            'not_robot' => '1',
            'captcha_token' => $token,
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout_and_redirect_to_home(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
