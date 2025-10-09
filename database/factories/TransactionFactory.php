<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_account_id' => \App\Models\PatientAccount::inRandomOrder()->first()?->id,
            'type' => $this->faker->randomElement(['debit', 'credit']),
            'amount' => $this->faker->numberBetween(1000, 100000),
            'method' => $this->faker->randomElement(['manual', 'electronic']),
            'note' => $this->faker->sentence,
        ];
    }
}
