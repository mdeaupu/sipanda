<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        Artisan::call('db:seed');
    }

    public function test_unauthenticated_admin_routes_redirect_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('admin.diseases.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('admin.symptoms.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('admin.cf-rules.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('admin.consultations.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get(route('admin.login'));
        $response->assertStatus(200);
        $response->assertSee('Masuk Admin');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@sipanda.local')->first();

        $this->assertNotNull($admin, 'Admin user should exist after seeding');
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->is_active);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
    }

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'role' => 'user',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_inactive_admin_cannot_access_admin_routes(): void
    {
        $admin = User::where('email', 'admin@sipanda.local')->first();
        $admin->update(['is_active' => false]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_login_with_invalid_credentials_is_rejected(): void
    {
        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@sipanda.local',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_login_with_valid_credentials_succeeds(): void
    {
        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@sipanda.local',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'admin@sipanda.local')->first());
    }

    public function test_logout_redirects_to_login(): void
    {
        $admin = User::where('email', 'admin@sipanda.local')->first();

        $response = $this->actingAs($admin)->post(route('admin.logout'));
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
