<?php

namespace Database\Seeders;

use App\Models\CheckInCode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CheckInCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CheckInCode::create([
            'code' => 'abcd'
        ]);
    }
}
