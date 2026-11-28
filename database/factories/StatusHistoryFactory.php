<?php

namespace Database\Factories;

use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StatusHistory>
 */
class StatusHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'laundry_transaction_id' => LaundryTransaction::factory(),
            'from_status' => null,
            'to_status' => TransactionStatus::Diterima,
            'changed_by' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function transition(?TransactionStatus $from, TransactionStatus $to): static
    {
        return $this->state(fn (array $attributes): array => [
            'from_status' => $from,
            'to_status' => $to,
        ]);
    }
}
