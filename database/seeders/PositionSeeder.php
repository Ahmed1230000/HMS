<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // Executive
            [
                'name' => 'Hospital Manager',
                'code' => 'HOSPITAL_MANAGER',
                'level' => 'executive',
                'is_root' => true,
                'description' => 'Responsible for overall hospital administration and operations.',
            ],
            [
                'name' => 'Medical Director',
                'code' => 'MEDICAL_DIRECTOR',
                'level' => 'executive',
                'is_root' => true,
                'description' => 'Responsible for medical services and clinical departments.',
            ],

            // Administrative Managers
            [
                'name' => 'HR Manager',
                'code' => 'HR_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for human resources management.',
            ],
            [
                'name' => 'Finance Manager',
                'code' => 'FINANCE_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for hospital financial management.',
            ],
            [
                'name' => 'Administration Manager',
                'code' => 'ADMINISTRATION_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for administrative affairs.',
            ],
            [
                'name' => 'Operations Manager',
                'code' => 'OPERATIONS_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for daily hospital operations.',
            ],

            // Medical Managers
            [
                'name' => 'Cardiology Manager',
                'code' => 'CARDIOLOGY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the cardiology department.',
            ],
            [
                'name' => 'Emergency Manager',
                'code' => 'EMERGENCY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the emergency department.',
            ],
            [
                'name' => 'Surgery Manager',
                'code' => 'SURGERY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the surgery department.',
            ],
            [
                'name' => 'Internal Medicine Manager',
                'code' => 'INTERNAL_MEDICINE_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the internal medicine department.',
            ],
            [
                'name' => 'Pediatrics Manager',
                'code' => 'PEDIATRICS_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the pediatrics department.',
            ],
            [
                'name' => 'Nursing Manager',
                'code' => 'NURSING_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for nursing services.',
            ],
            [
                'name' => 'Pharmacy Manager',
                'code' => 'PHARMACY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for pharmacy services.',
            ],
            [
                'name' => 'Laboratory Manager',
                'code' => 'LABORATORY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for laboratory services.',
            ],
            [
                'name' => 'Radiology Manager',
                'code' => 'RADIOLOGY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for radiology services.',
            ],
            [
                'name' => 'Physiotherapy Manager',
                'code' => 'PHYSIOTHERAPY_MANAGER',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for physiotherapy services.',
            ],

            // Supervisors
            [
                'name' => 'Supervisor',
                'code' => 'SUPERVISOR',
                'level' => 'supervisor',
                'is_root' => false,
                'description' => 'Supervises daily activities within a department or team.',
            ],

            // Team Leaders
            [
                'name' => 'Team Leader',
                'code' => 'TEAM_LEADER',
                'level' => 'team_leader',
                'is_root' => false,
                'description' => 'Leads a specific team within a department.',
            ],

            // Employees
            [
                'name' => 'Doctor',
                'code' => 'DOCTOR',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides medical care to patients.',
            ],
            [
                'name' => 'Nurse',
                'code' => 'NURSE',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides nursing care to patients.',
            ],
            [
                'name' => 'Pharmacist',
                'code' => 'PHARMACIST',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides pharmacy services.',
            ],
            [
                'name' => 'Receptionist',
                'code' => 'RECEPTIONIST',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles patient reception and registration.',
            ],
            [
                'name' => 'Accountant',
                'code' => 'ACCOUNTANT',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles financial records and transactions.',
            ],
            [
                'name' => 'HR Specialist',
                'code' => 'HR_SPECIALIST',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles human resources activities.',
            ],
            [
                'name' => 'Medical Records Specialist',
                'code' => 'MEDICAL_RECORDS_SPECIALIST',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Manages medical records and documentation.',
            ],
            [
                'name' => 'Maintenance Technician',
                'code' => 'MAINTENANCE_TECHNICIAN',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Maintains hospital equipment and facilities.',
            ],
            [
                'name' => 'Security Officer',
                'code' => 'SECURITY_OFFICER',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Maintains hospital security.',
            ],
        ];

        $now = now();

        $positions = collect($positions)
            ->map(function ($position) use ($now) {
                $position['created_at'] = $now;
                $position['updated_at'] = $now;

                return $position;
            })
            ->toArray();

        DB::table('job_positions')->upsert(
            $positions,
            ['code'],
            ['name', 'level', 'is_root', 'description', 'updated_at']
        );
    }
}
