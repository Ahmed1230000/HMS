<?php

namespace App\Domains\DoctorProfile\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DoctorProfile;

class DoctorProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DoctorProfile::factory()
            ->count(10)
            ->create();
    }
}