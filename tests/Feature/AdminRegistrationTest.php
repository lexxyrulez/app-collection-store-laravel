<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_first_admin_can_register_and_is_signed_in(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee(route('admin.register'), false);

        $this->post('/admin/register', [
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ])->assertRedirect(route('admin.apps.index'));

        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_registration_closes_once_an_admin_exists(): void
    {
        User::factory()->create(['is_admin' => true]);

        $this->get('/admin/login')->assertOk()->assertDontSee(route('admin.register'), false);
        $this->get('/admin/register')->assertRedirect(route('login'));

        $this->post('/admin/register', [
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.com']);
        $this->assertGuest();
    }
}
