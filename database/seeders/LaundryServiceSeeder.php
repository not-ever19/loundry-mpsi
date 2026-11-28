<?php

namespace Database\Seeders;

use App\Models\LaundryService;
use Illuminate\Database\Seeder;

class LaundryServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->services() as $service) {
            LaundryService::query()->firstOrCreate(
                ['name' => $service['name']],
                $service,
            );
        }
    }

    /**
     * @return list<array{name: string, price_per_kg: float, description: string, is_active: bool}>
     */
    private function services(): array
    {
        return [
            ['name' => 'Cuci Kering', 'price_per_kg' => 7000, 'description' => 'Cuci dan pengeringan saja.', 'is_active' => true],
            ['name' => 'Cuci Setrika', 'price_per_kg' => 9000, 'description' => 'Cuci, kering, dan setrika.', 'is_active' => true],
            ['name' => 'Express', 'price_per_kg' => 14000, 'description' => 'Prioritas selesai lebih cepat.', 'is_active' => true],
            ['name' => 'Cuci Selimut', 'price_per_kg' => 12000, 'description' => 'Perawatan selimut dan bed cover.', 'is_active' => true],
        ];
    }
}
