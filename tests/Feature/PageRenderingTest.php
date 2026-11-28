<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\Models\User;
use App\TransactionStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();
        $service = LaundryService::factory()->create();
        $transaction = LaundryTransaction::factory()
            ->for($customer)
            ->for($service, 'service')
            ->create();

        $this->actingAs($admin);

        $this->get(route('dashboard'))->assertStatus(200);
        $this->get(route('users.index'))->assertStatus(200);
        $this->get(route('users.create'))->assertStatus(200);
        $this->get(route('users.show', $admin))->assertStatus(200);
        $this->get(route('users.edit', $admin))->assertStatus(200);
        $this->get(route('services.index'))->assertStatus(200);
        $this->get(route('services.create'))->assertStatus(200);
        $this->get(route('services.show', $service))->assertStatus(200);
        $this->get(route('services.edit', $service))->assertStatus(200);
        $this->get(route('customers.index'))->assertStatus(200);
        $this->get(route('customers.show', $customer))->assertStatus(200);
        $this->get(route('transactions.note', $transaction))->assertStatus(200);
        $this->get(route('reports.index'))->assertStatus(200);
    }

    public function test_petugas_pages_render(): void
    {
        $petugas = User::factory()->petugas()->create();
        $customer = Customer::factory()->create();
        $transaction = LaundryTransaction::factory()->for($customer)->create();

        $this->actingAs($petugas);

        $this->get(route('dashboard'))->assertStatus(200);
        $this->get(route('customers.index'))->assertStatus(200);
        $this->get(route('customers.create'))->assertStatus(200);
        $this->get(route('customers.edit', $customer))->assertStatus(200);
        $this->get(route('transactions.index'))->assertStatus(200);
        $this->get(route('transactions.create'))->assertStatus(200);
        $this->get(route('transactions.show', $transaction))->assertStatus(200);
        $this->get(route('transactions.note', $transaction))->assertStatus(200);
    }

    public function test_customer_portal_pages_render(): void
    {
        $customer = Customer::factory()->withUser()->create();
        $transaction = LaundryTransaction::factory()->for($customer)->create();

        StatusHistory::factory()
            ->for($transaction, 'transaction')
            ->transition(null, TransactionStatus::Diterima)
            ->create();

        $this->actingAs($customer->user);

        $this->get(route('portal.index'))->assertStatus(200);
        $this->get(route('portal.show', $transaction))->assertStatus(200);
    }
}
