<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        if (Customer::query()->exists()) {
            return;
        }

        $pelanggan = User::query()->where('email', 'pelanggan@laundry.test')->firstOrFail();

        Customer::factory()->create([
            'user_id' => $pelanggan->id,
            'name' => 'Pelanggan Contoh',
            'phone' => '081234567890',
            'email' => $pelanggan->email,
            'address' => 'Jl. Merdeka No. 1',
        ]);

        Customer::factory()->count(3)->create();
    }
}
