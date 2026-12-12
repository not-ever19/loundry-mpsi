<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_opened(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200)
            ->assertSeeText('Masuk');
    }

    public function test_admin_can_login_and_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_invalid_credentials_show_validation_error(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_pelanggan_cannot_open_staff_dashboard(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();

        $response = $this->actingAs($pelanggan)->get(route('dashboard'));

        $response->assertStatus(403);
    }

    public function test_petugas_cannot_open_admin_dashboard(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->get(route('dashboard'));

        $response->assertStatus(403);
    }

    public function test_petugas_login_redirects_to_transactions(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->post(route('login.store'), [
            'email' => $petugas->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('petugas.transactions.index'));
        $this->assertAuthenticatedAs($petugas, 'petugas');
    }

    public function test_petugas_cannot_open_service_management(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->get(route('services.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_petugas_account(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@laundry.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => UserRole::Petugas->value,
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'petugas.baru@laundry.test',
            'role' => UserRole::Petugas->value,
        ]);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_and_petugas_sessions_do_not_collide_in_same_browser(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post(route('login.store'), [
            'email' => $petugas->email,
            'password' => 'password',
        ])->assertRedirect(route('petugas.transactions.index'));

        $this->get(route('dashboard'))->assertStatus(200)->assertSeeText($admin->name);
        $this->get(route('reports.index'))->assertStatus(200);
        $this->get(route('admin.transactions.index'))->assertStatus(200)->assertSeeText('Riwayat Transaksi Cucian');
        $this->get(route('admin.status.check'))->assertStatus(200)->assertSeeText($admin->name);

        $this->get(route('petugas.transactions.index'))->assertStatus(200)->assertSeeText('Antrean Cucian');
        $this->get(route('petugas.status.check'))->assertStatus(200)->assertSeeText($petugas->name);
    }
}
