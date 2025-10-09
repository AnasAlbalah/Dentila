<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('first day of January this year', '+1 month');

        $doctor = Employee::whereHas('user.roles', function ($q) {
            $q->where('name', 'doctor');
        })->inRandomOrder()->first();

        return [
            'patient_id' => \App\Models\Patient::inRandomOrder()->first()?->id,
            'employee_id' => $doctor->id,
            'appointment_status_id' => $this->faker->numberBetween(1, 9), // من جدول statuses
            'start_time' => $start,
            'end_time' => Carbon::parse($start)->addMinutes(30),
        ];
    }
}
