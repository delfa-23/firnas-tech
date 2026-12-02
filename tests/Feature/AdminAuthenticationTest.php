<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_routes_redirect_guests_to_the_admin_login(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));
    }

    public function test_an_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery-staple',
            'role' => 'admin',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery-staple',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_non_admin_accounts_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'correct-horse-battery-staple',
            'role' => 'teacher',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'staff@example.com',
            'password' => 'correct-horse-battery-staple',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_seeder_creates_the_configured_admin_account(): void
    {
        config([
            'admin.email' => 'admin@example.com',
            'admin.name' => 'Firnas Admin',
            'admin.password' => '12345678',
        ]);

        $this->seed(AdminSeeder::class);

        $admin = User::query()->sole();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'name' => 'Firnas Admin',
            'role' => 'admin',
        ]);
        $this->assertTrue(Hash::check('12345678', $admin->password));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_seeder_rejects_passwords_shorter_than_eight_characters(): void
    {
        config([
            'admin.email' => 'admin@example.com',
            'admin.name' => 'Firnas Admin',
            'admin.password' => '1234567',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Set ADMIN_PASSWORD to at least 8 characters');

        $this->seed(AdminSeeder::class);
    }

    public function test_public_registration_route_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
