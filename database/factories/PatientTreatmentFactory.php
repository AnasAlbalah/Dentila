<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\Category;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientTreatmentFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = $this->faker->dateTimeBetween('first day of January this year', 'now');
        $updatedAt = $this->faker->dateTimeBetween($createdAt, 'now'); // يضمن updated >= created

        $doctor = Employee::whereHas('user.roles', function ($q) {
            $q->where('name', 'doctor');
        })->inRandomOrder()->first();

        return [
            'doctor_id' => $doctor?->id, // fallback لو ما عندك أطباء
            'patient_id' => Patient::inRandomOrder()->first()?->id ?? Patient::factory(),
            'name' => $this->faker->sentence(3),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'cost' => $this->faker->numberBetween(5000, 50000),
            'tooth_status_id' => $this->faker->optional()->numberBetween(1, 6),
            'main_complaint' => $this->faker->optional()->sentence,
            'diagnoses' => $this->faker->optional()->sentence,
            'finished' => $this->faker->boolean(20),
            'complete_percentage' => $this->faker->numberBetween(0, 100),
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
