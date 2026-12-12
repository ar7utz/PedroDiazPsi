<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_panel_and_cannot_update_content(): void
    {
        Storage::fake('local');

        $this->get(route('Admin.PainelAdmPainel'))
            ->assertRedirect(route('Admin.LoginLoginAdmin'));

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => ['brand' => ['name' => 'Intruder']],
        ])->assertRedirect(route('Admin.LoginLoginAdmin'));

        Storage::disk('local')->assertMissing('site-content/content.json');
    }

    public function test_authenticated_non_admin_is_forbidden_from_panel_and_update(): void
    {
        Storage::fake('local');

        $this->actingAs(User::factory()->create())
            ->get(route('Admin.PainelAdmPainel'))
            ->assertForbidden();

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => ['brand' => ['name' => 'Intruder']],
        ])->assertForbidden();

        Storage::disk('local')->assertMissing('site-content/content.json');
    }

    public function test_admin_can_log_in_and_reach_the_panel(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'a-strong-admin-password',
        ]);

        $this->post(route('Admin.LoginLoginAdmin'), [
            'email' => 'admin@example.com',
            'password' => 'a-strong-admin-password',
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('Admin.PainelAdmPainel'))->assertOk();
    }

    public function test_regular_user_credentials_cannot_authenticate_to_the_admin_panel(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'a-strong-user-password',
            'is_admin' => false,
        ]);

        $this->post(route('Admin.LoginLoginAdmin'), [
            'email' => 'user@example.com',
            'password' => 'a-strong-user-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_out_and_session_is_no_longer_authorized(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('Admin.LogoutLogoutAdmin'))
            ->assertRedirect(route('Admin.LoginLoginAdmin'));

        $this->assertGuest();
        $this->get(route('Admin.PainelAdmPainel'))
            ->assertRedirect(route('Admin.LoginLoginAdmin'));
    }

    public function test_admin_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('Admin.LoginLoginAdmin'), [
                'email' => 'unknown@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('Admin.LoginLoginAdmin'), [
            'email' => 'unknown@example.com',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }
}
