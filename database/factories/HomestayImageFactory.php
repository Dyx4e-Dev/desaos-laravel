<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HomestayImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image_path' => 'homestays/default.png',
        ];
    }
}
