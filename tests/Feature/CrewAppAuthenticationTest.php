<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrewAppAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['crew.web_enabled' => true]);
    }

    public function test_crew_app_uses_the_laravel_login_and_dashboard(): void
    {
        $this->withoutVite();
        $crew = User::factory()->create(['role' => 'crew', 'is_active' => true]);

        $this->get(route('crew.app'))->assertOk()
            ->assertViewIs('auth.login')->assertSee(route('crew.app.login'));
        $this->post(route('crew.app.login'), ['email' => $crew->email, 'password' => 'password'])
            ->assertRedirect(route('crew.dashboard'));
        $this->assertAuthenticatedAs($crew);

        $this->get(route('crew.dashboard'))->assertOk()->assertViewIs('crew.dashboard');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('crew.app'));
        $this->assertGuest();
    }

    public function test_crew_app_rejects_admin_and_inactive_credentials(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $inactive = User::factory()->create(['role' => 'crew', 'is_active' => false]);

        foreach ([$admin, $inactive] as $user) {
            $this->from(route('crew.app'))
                ->post(route('crew.app.login'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route('crew.app'))
                ->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        $this->actingAs($admin)->get(route('crew.app'))->assertForbidden();
    }

    public function test_an_admin_can_still_sign_in_from_the_web(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->get(route('login'))->assertOk()->assertSee(route('login'));
        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect();
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_expired_app_session_returns_to_crew_login(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 SOPCrewAndroid/1.0')
            ->get(route('login'))->assertRedirect(route('crew.app'));
    }

    public function test_deactivated_crew_is_logged_out_during_an_active_session(): void
    {
        $crew = User::factory()->create(['role' => 'crew', 'is_active' => true]);
        $this->post(route('crew.app.login'), ['email' => $crew->email, 'password' => 'password'])
            ->assertRedirect(route('crew.dashboard'));

        $crew->update(['is_active' => false]);
        $this->app['auth']->forgetGuards();

        $this->get(route('crew.dashboard'))->assertRedirect(route('crew.app'));
        $this->assertGuest();
    }
}
