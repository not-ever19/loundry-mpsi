<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\LaundryTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_create_customer(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->post(route('customers.store'), [
            'name' => 'Pelanggan Baru',
            'phone' => '081234567890',
            'email' => 'pelanggan.baru@laundry.test',
            'address' => 'Jl. Sudirman No. 5',
        ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Baru',
            'phone' => '081234567890',
        ]);
    }

    public function test_guest_cannot_create_customer(): void
    {
        $response = $this->post(route('customers.store'), [
            'name' => 'Pelanggan Baru',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->post(route('customers.store'), [
            'name' => 'Pelanggan Baru',
            'phone' => 'telepon salah',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_with_transactions_cannot_be_deleted(): void
    {
        $petugas = User::factory()->petugas()->create();
        $customer = Customer::factory()->create();
        LaundryTransaction::factory()->for($customer)->create();

        $this->actingAs($petugas)->delete(route('customers.destroy', $customer));

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }

    public function test_pelanggan_cannot_open_customer_management(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();

        $response = $this->actingAs($pelanggan)->get(route('customers.index'));

        $response->assertStatus(403);
    }
}
