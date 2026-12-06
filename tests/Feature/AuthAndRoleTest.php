<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered_for_guests(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Swara');
    }

    public function test_user_can_login_with_valid_credentials_and_logout(): void
    {
        $user = User::factory()->create([
            'role' => 'pembina',
            'password' => bcrypt('secret123'),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $loginResponse->assertSessionHas('success');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect('/login');
        $logoutResponse->assertSessionHas('success');
        $this->assertGuest();
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_access_restrictions_are_enforced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pembina = User::factory()->create(['role' => 'pembina']);
        $pengurus = User::factory()->create(['role' => 'pengurus']);
        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($admin)->get('/admin/area')->assertOk();
        $this->actingAs($admin)->get('/pembina/area')->assertOk();
        $this->actingAs($admin)->get('/pengurus/area')->assertOk();
        $this->actingAs($admin)->get('/anggota/area')->assertOk();

        $this->actingAs($pembina)->get('/admin/area')->assertForbidden();
        $this->actingAs($pembina)->get('/pembina/area')->assertOk();

        $this->actingAs($pengurus)->get('/admin/area')->assertForbidden();
        $this->actingAs($pengurus)->get('/pembina/area')->assertForbidden();
        $this->actingAs($pengurus)->get('/pengurus/area')->assertOk();

        $this->actingAs($anggota)->get('/admin/area')->assertForbidden();
        $this->actingAs($anggota)->get('/pembina/area')->assertForbidden();
        $this->actingAs($anggota)->get('/pengurus/area')->assertForbidden();
        $this->actingAs($anggota)->get('/anggota/area')->assertOk();
    }
}

