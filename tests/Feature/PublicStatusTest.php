<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\TransactionStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_page_can_be_opened(): void
    {
        $response = $this->get(route('status.check'));

        $response->assertStatus(200)
            ->assertSeeText('Cek Status Cucian');
    }

    public function test_public_check_finds_transaction_by_invoice_and_phone(): void
    {
        $customer = Customer::factory()->create(['name' => 'Rahasia Pelanggan', 'phone' => '081234567890']);
        $transaction = LaundryTransaction::factory()
            ->for($customer)
            ->create(['status' => TransactionStatus::ProsesCuci]);

        StatusHistory::factory()
            ->for($transaction, 'transaction')
            ->transition(null, TransactionStatus::Diterima)
            ->create();

        $response = $this->post(route('status.check.submit'), [
            'invoice_number' => strtolower($transaction->invoice_number),
            'phone' => '0812-3456 7890',
        ]);

        $response->assertStatus(200)
            ->assertSeeText($transaction->invoice_number)
            ->assertSeeText('Proses Cuci')
            ->assertDontSeeText('Rahasia Pelanggan')
            ->assertDontSeeText('081234567890');
    }

    public function test_wrong_phone_does_not_reveal_transaction(): void
    {
        $customer = Customer::factory()->create(['phone' => '081234567890']);
        $transaction = LaundryTransaction::factory()->for($customer)->create();

        $response = $this->post(route('status.check.submit'), [
            'invoice_number' => $transaction->invoice_number,
            'phone' => '089999999999',
        ]);

        $response->assertStatus(200)
            ->assertSeeText('Data tidak ditemukan.')
            ->assertDontSeeText('Berat cucian');
    }

    public function test_invalid_check_input_is_rejected(): void
    {
        $response = $this->post(route('status.check.submit'), [
            'invoice_number' => '',
            'phone' => 'abc',
        ]);

        $response->assertSessionHasErrors(['invoice_number', 'phone']);
    }
}
