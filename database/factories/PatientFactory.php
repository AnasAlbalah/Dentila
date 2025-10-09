<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = $this->faker->dateTimeBetween('first day of January this year', 'now');
        $updatedAt = $this->faker->dateTimeBetween($createdAt, 'now'); // يضمن updated >= created

        return [
            'user_id' => \App\Models\User::factory(),
            'name' => $this->faker->name,
            'phone_number' => $this->faker->unique()->numerify('09########'),
            'birthdate' => $this->faker->date(),
            'gender' => $this->faker->randomElement([0, 1]),
            'job' => $this->faker->jobTitle,
            'marital_status' => $this->faker->randomElement(['أعزب', 'متزوج']),
            'address' => $this->faker->address,
            'social_history' => $this->faker->sentence,
            'note' => $this->faker->optional()->sentence,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
