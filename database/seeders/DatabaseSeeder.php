<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesPermissionsSeeder::class,
            MedicationSeeder::class,
            TreatmentNoteSeeder::class,
            ToothStatusSeeder::class,
            TreatmentPlanSeeder::class,
            DiseaseSeeder::class,
            IntakeMedicationSeeder::class,
            PatientSeeder::class,
            ToothSeeder::class,
            PatientTreatmentSeeder::class,
            EmployeeSeeder::class,
            PatientAccountSeeder::class,
            AppointmentStatusSeeder::class,
            AppointmentSeeder::class,
            QueueTurnStatusSeeder::class,
            CheckInCodeSeeder::class,
        ]);

        \App\Models\Patient::factory(25)->create()->each(function ($patient) {
            \App\Models\PatientAccount::factory()->create([
                'patient_id' => $patient->id
            ]);
        });
        \App\Models\PatientTreatment::factory(25)->create();
        \App\Models\Appointment::factory(50)->create();
        \App\Models\Transaction::factory(50)->create();
        \App\Models\TreatmentEvaluation::factory(15)->create();
    }
}
