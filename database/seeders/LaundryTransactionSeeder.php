<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\Models\User;
use App\TransactionStatus;
use Illuminate\Database\Seeder;

class LaundryTransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (LaundryTransaction::query()->exists()) {
            return;
        }

        $customers = Customer::query()->orderBy('id')->get();
        $services = LaundryService::query()->active()->orderBy('id')->get();
        $petugas = User::query()->where('email', 'petugas@laundry.test')->firstOrFail();

        foreach (TransactionStatus::sequence() as $index => $status) {
            $customer = $customers[$index % $customers->count()];
            $service = $services[$index % $services->count()];
            $previousStatus = TransactionStatus::sequence()[$index - 1] ?? null;

            $transaction = LaundryTransaction::factory()
                ->for($customer)
                ->for($service, 'service')
                ->atStatus($status)
                ->make([
                    'entered_at' => now()->subDays(4 - $index),
                    'created_by' => $petugas->id,
                ]);

            $transaction->price_per_kg = $service->price_per_kg;
            $transaction->total_amount = round($transaction->weight_kg * $service->price_per_kg, 2);
            $transaction->save();

            StatusHistory::factory()
                ->for($transaction, 'transaction')
                ->transition($previousStatus, $status)
                ->create([
                    'changed_by' => $petugas->id,
                    'created_at' => $transaction->entered_at,
                    'updated_at' => $transaction->entered_at,
                ]);
        }
    }
}
