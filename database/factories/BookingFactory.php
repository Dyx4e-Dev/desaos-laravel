<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\TourismPackage;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $package = TourismPackage::inRandomOrder()->first();
        $customer = User::where('role', User::ROLE_CUSTOMER)->inRandomOrder()->first();
        $participants = $this->faker->numberBetween(1, 5);
        $unitPrice = $package ? $package->price : 100;
        $totalPrice = $unitPrice * $participants;

        return [
            'booking_code' => 'DSO-' . now()->format('Ymd') . '-' . strtoupper($this->faker->bothify('????##')),
            'customer_id' => $customer ? $customer->id : 1,
            'tourism_package_id' => $package ? $package->id : 1,
            'booking_date' => $this->faker->dateTimeBetween('+1 days', '+30 days')->format('Y-m-d'),
            'participants' => $participants,
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'completed', 'cancelled']),
        ];
    }
}
