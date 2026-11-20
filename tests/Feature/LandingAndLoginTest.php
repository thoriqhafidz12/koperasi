<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndLoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat user uji (kolom `role` wajib diisi pada tabel users).
     */
    private function makeUser(): User
    {
        return User::factory()->create(['role' => 1]);
    }

    public function test_guest_can_view_landing_page_with_login_form(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('Master COA')
            ->assertSee('Pinjaman')
            ->assertSee('Akuntansi')
            ->assertSee('Bendahara');
    }

    public function test_legacy_login_url_redirects_to_landing(): void
    {
        $this->get('/login')->assertRedirect('/');
    }

    public function test_authenticated_user_is_redirected_from_landing_to_dashboard(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/')->assertRedirect('/dashboard');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = $this->makeUser();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $user = $this->makeUser();

        $response = $this->from('/')->post('/login', [
            'email' => $user->email,
            'password' => 'salah-sandi',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/')
            ->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password');
    }

    public function test_login_validates_required_email_and_password(): void
    {
        $this->from('/')->post('/login', [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_too_many_attempts(): void
    {
        $user = $this->makeUser();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah-sandi']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_user_can_logout_and_see_status_message(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post('/logout')
            ->assertRedirect('/')
            ->assertSessionHas('status', 'Anda telah keluar dari sistem dengan aman.');

        $this->assertGuest();
    }
}
