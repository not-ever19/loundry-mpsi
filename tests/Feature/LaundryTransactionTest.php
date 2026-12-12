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

class LaundryTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_create_transaction_with_automatic_total(): void
    {
        $petugas = User::factory()->petugas()->create();
        $data = $this->transactionData();
        $data['submission_token'] = $this->submissionToken($petugas);

        $response = $this->actingAs($petugas)->post(route('transactions.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseCount('laundry_transactions', 1);

        $transaction = LaundryTransaction::query()->firstOrFail();

        $this->assertMatchesRegularExpression('/^INV-\d{8}-[A-Z0-9]{6}$/', $transaction->invoice_number);
        $this->assertSame(30000.0, (float) $transaction->total_amount);
        $this->assertSame(TransactionStatus::Diterima, $transaction->status);
        $this->assertSame(1, StatusHistory::query()->count());
    }

    public function test_duplicate_submission_token_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();
        $data = $this->transactionData();
        $data['submission_token'] = $this->submissionToken($petugas);

        $this->actingAs($petugas)->post(route('transactions.store'), $data)->assertRedirect();

        $response = $this->post(route('transactions.store'), $data);

        $response->assertSessionHasErrors('submission_token');
        $this->assertDatabaseCount('laundry_transactions', 1);
    }

    public function test_invalid_weight_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();
        $data = $this->transactionData(['weight_kg' => 0]);
        $data['submission_token'] = $this->submissionToken($petugas);

        $response = $this->actingAs($petugas)->post(route('transactions.store'), $data);

        $response->assertSessionHasErrors('weight_kg');
        $this->assertDatabaseCount('laundry_transactions', 0);
    }

    public function test_new_customer_can_be_created_with_transaction(): void
    {
        $petugas = User::factory()->petugas()->create();
        $service = LaundryService::factory()->create(['price_per_kg' => 10000]);
        $data = [
            'customer_id' => '',
            'new_customer_name' => 'Pelanggan Langsung',
            'new_customer_phone' => '081299990000',
            'new_customer_email' => 'langsung@laundry.test',
            'new_customer_address' => 'Jl. Baru No. 2',
            'laundry_service_id' => $service->id,
            'weight_kg' => 2,
            'entered_at' => now()->format('Y-m-d\TH:i'),
            'submission_token' => $this->submissionToken($petugas),
        ];

        $response = $this->actingAs($petugas)->post(route('transactions.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('customers', ['phone' => '081299990000']);
        $this->assertDatabaseHas('laundry_transactions', ['weight_kg' => 2, 'total_amount' => 20000]);
    }

    public function test_status_can_advance_only_to_next_step(): void
    {
        $petugas = User::factory()->petugas()->create();
        $transaction = LaundryTransaction::factory()->create(['status' => TransactionStatus::Diterima]);

        $this->actingAs($petugas)->post(route('transactions.status.update', $transaction), [
            'status' => TransactionStatus::ProsesCuci->value,
        ])->assertRedirect();

        $transaction->refresh();
        $this->assertSame(TransactionStatus::ProsesCuci, $transaction->status);

        $response = $this->post(route('transactions.status.update', $transaction), [
            'status' => TransactionStatus::Selesai->value,
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertSame(TransactionStatus::ProsesCuci, $transaction->fresh()->status);
    }

    public function test_completed_at_is_recorded_when_status_becomes_selesai(): void
    {
        $petugas = User::factory()->petugas()->create();
        $transaction = LaundryTransaction::factory()->atStatus(TransactionStatus::SiapDiambil)->create();

        $this->actingAs($petugas)->post(route('transactions.status.update', $transaction), [
            'status' => TransactionStatus::Selesai->value,
        ])->assertRedirect();

        $transaction->refresh();

        $this->assertSame(TransactionStatus::Selesai, $transaction->status);
        $this->assertNotNull($transaction->completed_at);
    }

    public function test_pelanggan_cannot_view_another_customers_transaction(): void
    {
        $pelanggan = Customer::factory()->withUser()->create();
        $otherCustomer = Customer::factory()->create();
        $transaction = LaundryTransaction::factory()->for($otherCustomer)->create();

        $response = $this->actingAs($pelanggan->user)
            ->get(route('transactions.show', $transaction));

        $response->assertStatus(403);
    }

    public function test_transaction_can_be_searched_by_customer_name(): void
    {
        $petugas = User::factory()->petugas()->create();
        $customer = Customer::factory()->create(['name' => 'Andi Cari']);
        $transaction = LaundryTransaction::factory()->for($customer)->create();

        $response = $this->actingAs($petugas)->get(route('transactions.index', ['search' => 'Andi']));

        $response->assertStatus(200)
            ->assertSeeText('Andi Cari')
            ->assertSeeText($transaction->invoice_number);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function transactionData(array $overrides = []): array
    {
        $service = LaundryService::factory()->create(['price_per_kg' => 10000]);
        $customer = Customer::factory()->create();

        return array_merge([
            'customer_id' => $customer->id,
            'laundry_service_id' => $service->id,
            'weight_kg' => 3,
            'entered_at' => now()->format('Y-m-d\TH:i'),
            'notes' => 'Cuci biasa.',
        ], $overrides);
    }

    private function submissionToken(User $user): string
    {
        $this->actingAs($user)->get(route('transactions.create'))->assertStatus(200);

        return (string) session('transaction_submission_token');
    }

    public function test_opening_two_create_tabs_allows_submitting_first_tab_token(): void
    {
        $petugas = User::factory()->petugas()->create();
        $customer = Customer::factory()->create();
        $service = LaundryService::factory()->create();

        $firstToken = $this->submissionToken($petugas);
        $this->submissionToken($petugas);

        $response = $this->actingAs($petugas)->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'laundry_service_id' => $service->id,
            'weight_kg' => '2.5',
            'entered_at' => now()->format('Y-m-d\TH:i'),
            'notes' => 'Tab pertama',
            'submission_token' => $firstToken,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('laundry_transactions', [
            'customer_id' => $customer->id,
            'notes' => 'Tab pertama',
        ]);
    }
}
