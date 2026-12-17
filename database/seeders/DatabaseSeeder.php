<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\DoctorProfile\Database\Seeders\DoctorProfileSeeder;
use App\Domains\Payment\Database\Seeders\PaymentSeeder;
use App\Domains\Invoice\Database\Seeders\InvoiceItemSeeder;
use App\Domains\Invoice\Database\Seeders\InvoiceSeeder;
use App\Domains\Pharmacy\Database\Seeders\MedicineItemSeeder;
use App\Domains\Request\Database\Seeders\RequestSeeder;
use App\Domains\Pharmacy\Database\Seeders\MedicineSeeder;
use App\Domains\Prescription\Database\Seeders\PrescriptionItemSeeder;
use App\Domains\Prescription\Database\Seeders\PrescriptionSeeder;
use App\Domains\MedicalRecord\Database\Seeders\MedicalRecordSeeder;
use App\Domains\Appointment\Database\Seeders\AppointmentSeeder;
use App\Domains\Patient\Database\Seeders\PatientSeeder;
use App\Domains\Employee\Database\Seeders\EmployeeSeeder;
use App\Domains\Doctor\Database\Seeders\DoctorSeeder;
use App\Domains\Hr\Database\Seeders\HrSeeder;
use App\Domains\Department\Database\Seeders\DepartmentSeeder;
use App\Domains\User\Database\Seeders\SuperAdminSeeder;
use App\Domains\User\Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            // RoleAndPermissionSeeder::class,
            // SuperAdminSeeder::class,
            // DepartmentSeeder::class,
            // PositionSeeder::class,
            EmployeeSeeder::class,
            // HrSeeder::class,
            // DoctorSeeder::class,
            // PatientSeeder::class,
            // AppointmentSeeder::class,
            // MedicalRecordSeeder::class,
            // PrescriptionSeeder::class,
            // PrescriptionItemSeeder::class,
            // MedicineSeeder::class,
            // RequestSeeder::class,
            // MedicineItemSeeder::class,
            // InvoiceSeeder::class,
            // InvoiceItemSeeder::class,
            // PaymentSeeder::class,
            // DoctorProfileSeeder::class,
        ]);
    }
}
