<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ($this->accounts() as $account) {
            User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                ],
            );
        }

        $this->call([
            LaundryServiceSeeder::class,
            CustomerSeeder::class,
            LaundryTransactionSeeder::class,
        ]);
    }

    /**
     * @return list<array{name: string, email: string, role: UserRole}>
     */
    private function accounts(): array
    {
        return [
            ['name' => 'Admin Laundry', 'email' => 'admin@laundry.test', 'role' => UserRole::Admin],
            ['name' => 'Petugas Laundry', 'email' => 'petugas@laundry.test', 'role' => UserRole::Petugas],
            ['name' => 'Pelanggan Contoh', 'email' => 'pelanggan@laundry.test', 'role' => UserRole::Pelanggan],
        ];
    }
}
