<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\PatientTreatment;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentEvaluationFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = $this->faker->dateTimeBetween('first day of January this year', 'now');
        $updatedAt = $this->faker->dateTimeBetween($createdAt, 'now'); // يضمن updated >= created

        $doctor = Employee::whereHas('user.roles', function ($q) {
            $q->where('name', 'doctor');
        })->inRandomOrder()->first();

        // اختار خطة علاج ما عندها تقييم
        $treatment = PatientTreatment::doesntHave('evaluation')->inRandomOrder()->first();

        return [
            'patient_id'            => $treatment?->patient_id,
            'doctor_id'             => $doctor?->id,
            'patient_treatment_id'  => $treatment?->id,
            'rating'                => $this->faker->numberBetween(1, 5),
            'comment'               => $this->faker->optional()->sentence,
            'created_at'            => $createdAt,
            'updated_at'            => $updatedAt,
        ];
    }
}
