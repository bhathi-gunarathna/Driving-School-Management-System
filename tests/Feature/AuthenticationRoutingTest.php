<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AuthenticationRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected Role $ownerRole;
    protected Role $coachRole;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->ownerRole = Role::findByName('Owner', 'web');
        $this->coachRole = Role::findByName('Coach', 'web');
    }

    public function test_guest_can_visit_login_and_protected_routes_redirect_to_login(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/coach/dashboard')->assertRedirect(route('login'));
    }

    public function test_guest_invalid_url_uses_the_custom_404_and_safe_dashboard_fallbacks(): void
    {
        $response = $this->get('/this-route-does-not-exist');

        $response->assertNotFound()
            ->assertSee('404 ERROR')
            ->assertSee('Back to Dashboard')
            ->assertSee('Go Back')
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_guest_invalid_internal_referrer_is_rejected_for_go_back(): void
    {
        $this->withHeader('Referer', 'http://127.0.0.1:8000/also-not-a-route')
            ->get('/this-route-does-not-exist')
            ->assertNotFound()
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_owner_login_authenticated_login_page_and_root_use_owner_dashboard(): void
    {
        $owner = User::factory()->create(['email' => 'owner-routing@example.test', 'password' => 'password']);
        $owner->assignRole($this->ownerRole);

        $this->post(route('login'), ['email' => $owner->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($owner);
        $this->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->get('/')->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_owner_404_links_to_owner_dashboard_and_only_uses_registered_referrer(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole($this->ownerRole);

        $response = $this->actingAs($owner)
            ->withHeader('Referer', route('admin.dashboard'))
            ->get('/missing-owner-page');

        $response->assertNotFound()
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertSee('Back to Dashboard')
            ->assertSee('Go Back');
    }

    public function test_coach_login_authenticated_login_page_root_and_404_use_coach_dashboard(): void
    {
        $coach = User::factory()->create(['email' => 'coach-routing@example.test', 'password' => 'password']);
        $coach->assignRole($this->coachRole);

        $this->post(route('login'), ['email' => $coach->email, 'password' => 'password'])
            ->assertRedirect(route('coach.dashboard'));
        $this->assertAuthenticatedAs($coach);
        $this->get('/login')->assertRedirect(route('coach.dashboard'));
        $this->get('/')->assertRedirect(route('coach.dashboard'));
        $this->get('/missing-coach-page')
            ->assertNotFound()
            ->assertSee('href="'.route('coach.dashboard').'"', false);
        $this->get(route('coach.dashboard'))->assertOk();
    }

    public function test_logout_then_protected_route_returns_guest_to_login_without_a_loop(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole($this->ownerRole);

        $this->actingAs($owner)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/login')->assertOk();
    }

    public function test_authentication_url_and_cookie_configuration_use_host_only_local_session(): void
    {
        $this->assertSame('http://127.0.0.1:8000', config('app.url'));
        $this->assertNull(config('session.domain'));
        $this->assertSame('/', config('session.path'));
        $this->assertSame('lax', config('session.same_site'));
    }
}
