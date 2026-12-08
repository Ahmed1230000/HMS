<?php

namespace Database\Seeders;

use App\Models\Department;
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
                'department_code' => null,
                'level' => 'executive',
                'is_root' => true,
                'description' => 'Responsible for overall hospital administration and operations.',
            ],
            [
                'name' => 'Medical Director',
                'code' => 'MEDICAL_DIRECTOR',
                'department_code' => null,
                'level' => 'executive',
                'is_root' => true,
                'description' => 'Responsible for medical services and clinical departments.',
            ],

            // Administrative Managers
            [
                'name' => 'HR Manager',
                'code' => 'HR_MANAGER',
                'department_code' => 'HR',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for human resources management.',
            ],
            [
                'name' => 'Finance Manager',
                'code' => 'FINANCE_MANAGER',
                'department_code' => 'FIN',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for hospital financial management.',
            ],
            [
                'name' => 'Administration Manager',
                'code' => 'ADMINISTRATION_MANAGER',
                'department_code' => 'ADMIN',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for administrative affairs.',
            ],
            [
                'name' => 'Operations Manager',
                'code' => 'OPERATIONS_MANAGER',
                'department_code' => null,
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for daily hospital operations.',
            ],

            // Medical Managers
            [
                'name' => 'Cardiology Manager',
                'code' => 'CARDIOLOGY_MANAGER',
                'department_code' => 'CARD',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the cardiology department.',
            ],
            [
                'name' => 'Emergency Manager',
                'code' => 'EMERGENCY_MANAGER',
                'department_code' => 'EMG',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the emergency department.',
            ],
            [
                'name' => 'Surgery Manager',
                'code' => 'SURGERY_MANAGER',
                'department_code' => 'SUR',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the surgery department.',
            ],
            [
                'name' => 'Internal Medicine Manager',
                'code' => 'INTERNAL_MEDICINE_MANAGER',
                'department_code' => 'IM',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the internal medicine department.',
            ],
            [
                'name' => 'Pediatrics Manager',
                'code' => 'PEDIATRICS_MANAGER',
                'department_code' => 'PED',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for the pediatrics department.',
            ],
            [
                'name' => 'Nursing Manager',
                'code' => 'NURSING_MANAGER',
                'department_code' => 'NUR',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for nursing services.',
            ],
            [
                'name' => 'Pharmacy Manager',
                'code' => 'PHARMACY_MANAGER',
                'department_code' => 'PHARM',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for pharmacy services.',
            ],
            [
                'name' => 'Laboratory Manager',
                'code' => 'LABORATORY_MANAGER',
                'department_code' => 'LAB',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for laboratory services.',
            ],
            [
                'name' => 'Radiology Manager',
                'code' => 'RADIOLOGY_MANAGER',
                'department_code' => 'RAD',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for radiology services.',
            ],
            [
                'name' => 'Physiotherapy Manager',
                'code' => 'PHYSIOTHERAPY_MANAGER',
                'department_code' => 'PHYS',
                'level' => 'manager',
                'is_root' => false,
                'description' => 'Responsible for physiotherapy services.',
            ],

            // Supervisors
            [
                'name' => 'Supervisor',
                'code' => 'SUPERVISOR',
                'department_code' => null,
                'level' => 'supervisor',
                'is_root' => false,
                'description' => 'Supervises daily activities within a department or team.',
            ],

            // Team Leaders
            [
                'name' => 'Team Leader',
                'code' => 'TEAM_LEADER',
                'department_code' => null,
                'level' => 'team_leader',
                'is_root' => false,
                'description' => 'Leads a specific team within a department.',
            ],

            // Employees
            [
                'name' => 'Doctor',
                'code' => 'DOCTOR',
                'department_code' => null,
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides medical care to patients.',
            ],
            [
                'name' => 'Nurse',
                'code' => 'NURSE',
                'department_code' => 'NUR',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides nursing care to patients.',
            ],
            [
                'name' => 'Pharmacist',
                'code' => 'PHARMACIST',
                'department_code' => 'PHARM',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Provides pharmacy services.',
            ],
            [
                'name' => 'Receptionist',
                'code' => 'RECEPTIONIST',
                'department_code' => 'REC',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles patient reception and registration.',
            ],
            [
                'name' => 'Accountant',
                'code' => 'ACCOUNTANT',
                'department_code' => 'FIN',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles financial records and transactions.',
            ],
            [
                'name' => 'HR Specialist',
                'code' => 'HR_SPECIALIST',
                'department_code' => 'HR',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Handles human resources activities.',
            ],
            [
                'name' => 'Medical Records Specialist',
                'code' => 'MEDICAL_RECORDS_SPECIALIST',
                'department_code' => 'MR',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Manages medical records and documentation.',
            ],
            [
                'name' => 'Maintenance Technician',
                'code' => 'MAINTENANCE_TECHNICIAN',
                'department_code' => 'MAINT',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Maintains hospital equipment and facilities.',
            ],
            [
                'name' => 'Security Officer',
                'code' => 'SECURITY_OFFICER',
                'department_code' => 'SEC',
                'level' => 'employee',
                'is_root' => false,
                'description' => 'Maintains hospital security.',
            ],
        ];

        $departments = Department::query()->pluck('id', 'code')->toArray();

        $positions = collect($positions)->map(function ($position) use ($departments) {

            $departmentCode = $position['department_code'] ?? null;

            $position['department_id'] = $departmentCode === null ? null : ($departments[$departmentCode] ?? null);
            $position['created_at'] = now();
            $position['updated_at'] = now();

            unset($position['department_code']);

            return $position;
        })->toArray();


        DB::table('job_positions')->upsert(
            $positions,
            ['code'],
            ['department_id', 'name', 'level', 'is_root', 'description', 'created_at', 'updated_at']
        );
    }
}
