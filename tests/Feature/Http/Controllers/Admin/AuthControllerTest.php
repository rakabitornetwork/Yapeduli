<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_valid_credentials_log_in_and_redirect_to_dashboard(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'rahasia123']);

        $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => 'rahasia123']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'salah'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'salah']);
        }

        $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'salah'])
            ->assertTooManyRequests();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_there_is_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }
}
