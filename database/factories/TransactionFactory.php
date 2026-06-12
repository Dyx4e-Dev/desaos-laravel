<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subtotal' => 0,
            'tax' => 0,
            'discount' => 0,
            'final_amount' => 0,
            'payment_method' => $this->faker->randomElement(['bank_transfer', 'credit_card', 'ewallet']),
            'status' => $this->faker->randomElement(['pending', 'success', 'failed']),
        ];
    }
}
