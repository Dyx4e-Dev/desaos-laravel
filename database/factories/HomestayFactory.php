<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class HomestayFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Homestay',
            'address' => $this->faker->address(),
            'capacity' => $this->faker->numberBetween(2, 10),
            'price_per_night' => $this->faker->randomFloat(2, 20, 100),
            'status' => $this->faker->randomElement(['available', 'occupied', 'maintenance']),
            'created_by' => User::where('role', User::ROLE_VILLAGE_ADMIN)->first()->id ?? 1,
        ];
    }
}
