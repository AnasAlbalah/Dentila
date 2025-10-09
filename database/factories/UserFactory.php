<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'phone_number' => $this->faker->unique()->numerify('09########'),
            'is_verified' => false,
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
