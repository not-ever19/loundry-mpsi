<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => fake()->name(),
            'phone' => '08'.fake()->unique()->numerify('##########'),
            'email' => fake()->boolean(60) ? fake()->unique()->safeEmail() : null,
            'address' => fake()->optional()->address(),
        ];
    }

    public function withUser(): static
    {
        return $this->for(User::factory()->pelanggan(), 'user');
    }

    public function withRole(UserRole $role): static
    {
        return $this->for(User::factory()->state(['role' => $role]), 'user');
    }
}
