<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_report_by_date_range(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();
        $service = LaundryService::factory()->create();

        $inside = LaundryTransaction::factory()
            ->for($customer)
            ->for($service, 'service')
            ->enteredAt('2026-11-10 10:00:00')
            ->create(['total_amount' => 50000]);

        $outside = LaundryTransaction::factory()
            ->for($customer)
            ->for($service, 'service')
            ->enteredAt('2026-10-10 10:00:00')
            ->create(['total_amount' => 75000]);

        $response = $this->actingAs($admin)->get(route('reports.index', [
            'from' => '2026-11-01',
            'to' => '2026-11-30',
            'group' => 'harian',
        ]));

        $response->assertStatus(200)
            ->assertSeeText($inside->invoice_number)
            ->assertSeeText('Rp 50.000')
            ->assertDontSeeText($outside->invoice_number);
    }

    public function test_report_can_be_grouped_by_month(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();
        $service = LaundryService::factory()->create();

        LaundryTransaction::factory()
            ->for($customer)
            ->for($service, 'service')
            ->enteredAt('2026-11-03 09:00:00')
            ->create(['total_amount' => 40000]);

        LaundryTransaction::factory()
            ->for($customer)
            ->for($service, 'service')
            ->enteredAt('2026-11-20 09:00:00')
            ->create(['total_amount' => 60000]);

        $response = $this->actingAs($admin)->get(route('reports.index', [
            'from' => '2026-11-01',
            'to' => '2026-11-30',
            'group' => 'bulanan',
        ]));

        $response->assertStatus(200)
            ->assertSeeText('11/2026')
            ->assertSeeText('Rp 100.000');
    }

    public function test_petugas_cannot_open_report(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->get(route('reports.index'));

        $response->assertStatus(403);
    }
}
