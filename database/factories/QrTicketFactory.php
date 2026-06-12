<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class QrTicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ticket_code' => 'TKT-' . strtoupper($this->faker->bothify('?????####')),
            'qr_image_path' => 'public/tickets/dummy.png',
            'status' => $this->faker->randomElement(['active', 'used']),
            'issued_at' => now(),
            'expired_at' => now()->addDays(7),
        ];
    }
}
