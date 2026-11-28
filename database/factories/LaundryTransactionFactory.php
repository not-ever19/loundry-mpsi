<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LaundryTransaction>
 */
class LaundryTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $weight = fake()->randomFloat(2, 1, 12);
        $price = fake()->randomFloat(2, 5000, 25000);

        return [
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
            'customer_id' => Customer::factory(),
            'laundry_service_id' => LaundryService::factory(),
            'weight_kg' => $weight,
            'price_per_kg' => $price,
            'total_amount' => round($weight * $price, 2),
            'status' => TransactionStatus::Diterima,
            'entered_at' => now(),
            'completed_at' => null,
            'created_by' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function atStatus(TransactionStatus $status): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
            'completed_at' => $status === TransactionStatus::Selesai
                ? ($attributes['entered_at'] ?? now())
                : null,
        ]);
    }

    public function enteredAt(mixed $dateTime): static
    {
        return $this->state(fn (array $attributes): array => [
            'entered_at' => $dateTime,
        ]);
    }
}
