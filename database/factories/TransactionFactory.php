<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(100000, 1000000);

        return [
            'transaction_reference' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper($this->faker->lexify('????')),
            'booking_id' => Booking::factory(),
            'subtotal' => $subtotal,
            'tax' => 0,
            'discount' => 0,
            'final_amount' => $subtotal,
            'payment_method' => $this->faker->randomElement(['bank_transfer', 'credit_card', 'ewallet']),
            'status' => $this->faker->randomElement(['pending', 'success', 'failed']),
        ];
    }
}
