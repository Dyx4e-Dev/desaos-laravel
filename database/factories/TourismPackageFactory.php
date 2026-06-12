<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Illuminate\Support\Str;

class TourismPackageFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->words(3, true);
        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . uniqid(),
            'category' => $this->faker->randomElement(['Adventure', 'Culture', 'Camping', 'Water Tourism']),
            'location' => $this->faker->city(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 50, 500),
            'duration' => $this->faker->numberBetween(1, 3) . ' Days',
            'capacity' => $this->faker->numberBetween(10, 50),
            'cover_image' => null,
            'status' => 'published',
            'created_by' => User::where('role', User::ROLE_VILLAGE_ADMIN)->first()->id ?? 1,
        ];
    }
}
