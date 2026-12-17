<?php

namespace App\Domains\Employee\Database\Seeders;

use App\Models\Department;
use App\Models\DoctorProfile;
use App\Models\Employee;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $creator = User::where('email', 'super_admin@gmail.com')
                ->firstOrFail();

            $departments = Department::query()
                ->pluck('id', 'code');

            $positions = JobPosition::query()
                ->pluck('id', 'code');

            $employees = [
                // Root employees
                [
                    'number' => 'EMP-0001',
                    'name' => 'Ahmed Hassan',
                    'email' => 'hospital.manager@hms.test',
                    'department' => 'ADMIN',
                    'position' => 'HOSPITAL_MANAGER',
                    'parent' => null,
                    'gender' => 'male',
                    'title' => 'Hospital Manager',
                ],
                [
                    'number' => 'EMP-0002',
                    'name' => 'Mohamed Ibrahim',
                    'email' => 'medical.director@hms.test',
                    'department' => 'MAFF',
                    'position' => 'MEDICAL_DIRECTOR',
                    'parent' => null,
                    'gender' => 'male',
                    'title' => 'Medical Director',
                ],

                // Administrative managers
                [
                    'number' => 'EMP-0003',
                    'name' => 'Sara Mohamed',
                    'email' => 'hr.manager@hms.test',
                    'department' => 'HR',
                    'position' => 'HR_MANAGER',
                    'parent' => 'EMP-0001',
                    'gender' => 'female',
                    'title' => 'HR Manager',
                ],
                [
                    'number' => 'EMP-0004',
                    'name' => 'Omar Khaled',
                    'email' => 'finance.manager@hms.test',
                    'department' => 'FIN',
                    'position' => 'FINANCE_MANAGER',
                    'parent' => 'EMP-0001',
                    'gender' => 'male',
                    'title' => 'Finance Manager',
                ],
                [
                    'number' => 'EMP-0005',
                    'name' => 'Mariam Adel',
                    'email' => 'administration.manager@hms.test',
                    'department' => 'ADMIN',
                    'position' => 'ADMINISTRATION_MANAGER',
                    'parent' => 'EMP-0001',
                    'gender' => 'female',
                    'title' => 'Administration Manager',
                ],
                [
                    'number' => 'EMP-0006',
                    'name' => 'Youssef Samir',
                    'email' => 'operations.manager@hms.test',
                    'department' => 'REC',
                    'position' => 'OPERATIONS_MANAGER',
                    'parent' => 'EMP-0001',
                    'gender' => 'male',
                    'title' => 'Operations Manager',
                ],

                // Medical department managers
                [
                    'number' => 'EMP-0007',
                    'name' => 'Khaled Mahmoud',
                    'email' => 'cardiology.manager@hms.test',
                    'department' => 'CARD',
                    'position' => 'CARDIOLOGY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'male',
                    'title' => 'Cardiology Manager',
                ],
                [
                    'number' => 'EMP-0008',
                    'name' => 'Nour Ahmed',
                    'email' => 'emergency.manager@hms.test',
                    'department' => 'EMG',
                    'position' => 'EMERGENCY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'female',
                    'title' => 'Emergency Manager',
                ],
                [
                    'number' => 'EMP-0009',
                    'name' => 'Mostafa Ali',
                    'email' => 'surgery.manager@hms.test',
                    'department' => 'SUR',
                    'position' => 'SURGERY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'male',
                    'title' => 'Surgery Manager',
                ],
                [
                    'number' => 'EMP-0010',
                    'name' => 'Heba Tarek',
                    'email' => 'internal.medicine.manager@hms.test',
                    'department' => 'IM',
                    'position' => 'INTERNAL_MEDICINE_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'female',
                    'title' => 'Internal Medicine Manager',
                ],
                [
                    'number' => 'EMP-0011',
                    'name' => 'Amr Hany',
                    'email' => 'pediatrics.manager@hms.test',
                    'department' => 'PED',
                    'position' => 'PEDIATRICS_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'male',
                    'title' => 'Pediatrics Manager',
                ],
                [
                    'number' => 'EMP-0012',
                    'name' => 'Dina Ashraf',
                    'email' => 'nursing.manager@hms.test',
                    'department' => 'NUR',
                    'position' => 'NURSING_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'female',
                    'title' => 'Nursing Manager',
                ],
                [
                    'number' => 'EMP-0013',
                    'name' => 'Hassan Fathy',
                    'email' => 'pharmacy.manager@hms.test',
                    'department' => 'PHARM',
                    'position' => 'PHARMACY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'male',
                    'title' => 'Pharmacy Manager',
                ],
                [
                    'number' => 'EMP-0014',
                    'name' => 'Mona Sameh',
                    'email' => 'laboratory.manager@hms.test',
                    'department' => 'LAB',
                    'position' => 'LABORATORY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'female',
                    'title' => 'Laboratory Manager',
                ],
                [
                    'number' => 'EMP-0015',
                    'name' => 'Tamer Nabil',
                    'email' => 'radiology.manager@hms.test',
                    'department' => 'RAD',
                    'position' => 'RADIOLOGY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'male',
                    'title' => 'Radiology Manager',
                ],
                [
                    'number' => 'EMP-0016',
                    'name' => 'Rania Adel',
                    'email' => 'physiotherapy.manager@hms.test',
                    'department' => 'PHYS',
                    'position' => 'PHYSIOTHERAPY_MANAGER',
                    'parent' => 'EMP-0002',
                    'gender' => 'female',
                    'title' => 'Physiotherapy Manager',
                ],

                // HR employees
                [
                    'number' => 'EMP-0017',
                    'name' => 'Mai Ibrahim',
                    'email' => 'hr.specialist1@hms.test',
                    'department' => 'HR',
                    'position' => 'HR_SPECIALIST',
                    'parent' => 'EMP-0003',
                    'gender' => 'female',
                    'title' => 'HR Specialist',
                ],
                [
                    'number' => 'EMP-0018',
                    'name' => 'Eslam Mostafa',
                    'email' => 'hr.specialist2@hms.test',
                    'department' => 'HR',
                    'position' => 'HR_SPECIALIST',
                    'parent' => 'EMP-0003',
                    'gender' => 'male',
                    'title' => 'HR Specialist',
                ],

                // Finance employees
                [
                    'number' => 'EMP-0019',
                    'name' => 'Mahmoud Adel',
                    'email' => 'accountant1@hms.test',
                    'department' => 'FIN',
                    'position' => 'ACCOUNTANT',
                    'parent' => 'EMP-0004',
                    'gender' => 'male',
                    'title' => 'Accountant',
                ],
                [
                    'number' => 'EMP-0020',
                    'name' => 'Nada Samir',
                    'email' => 'accountant2@hms.test',
                    'department' => 'FIN',
                    'position' => 'ACCOUNTANT',
                    'parent' => 'EMP-0004',
                    'gender' => 'female',
                    'title' => 'Accountant',
                ],

                // Reception and medical records
                [
                    'number' => 'EMP-0021',
                    'name' => 'Aya Mohamed',
                    'email' => 'receptionist1@hms.test',
                    'department' => 'REC',
                    'position' => 'RECEPTIONIST',
                    'parent' => 'EMP-0006',
                    'gender' => 'female',
                    'title' => 'Receptionist',
                ],
                [
                    'number' => 'EMP-0022',
                    'name' => 'Peter Sameh',
                    'email' => 'medical.records@hms.test',
                    'department' => 'MR',
                    'position' => 'MEDICAL_RECORDS_SPECIALIST',
                    'parent' => 'EMP-0006',
                    'gender' => 'male',
                    'title' => 'Medical Records Specialist',
                ],

                // Doctors
                [
                    'number' => 'EMP-0023',
                    'name' => 'Ahmed Khaled',
                    'email' => 'doctor.cardiology@hms.test',
                    'department' => 'CARD',
                    'position' => 'DOCTOR',
                    'parent' => 'EMP-0007',
                    'gender' => 'male',
                    'title' => 'Cardiologist',
                    'doctor' => [
                        'license_number' => 'LIC-CARD-001',
                        'specialization' => 'Cardiology',
                        'bio' => 'Specialist in cardiovascular diseases.',
                    ],
                ],
                [
                    'number' => 'EMP-0024',
                    'name' => 'Salma Hossam',
                    'email' => 'doctor.emergency@hms.test',
                    'department' => 'EMG',
                    'position' => 'DOCTOR',
                    'parent' => 'EMP-0008',
                    'gender' => 'female',
                    'title' => 'Emergency Physician',
                    'doctor' => [
                        'license_number' => 'LIC-EMG-001',
                        'specialization' => 'Emergency Medicine',
                        'bio' => 'Specialist in emergency and acute care.',
                    ],
                ],
                [
                    'number' => 'EMP-0025',
                    'name' => 'Karim Wael',
                    'email' => 'doctor.surgery@hms.test',
                    'department' => 'SUR',
                    'position' => 'DOCTOR',
                    'parent' => 'EMP-0009',
                    'gender' => 'male',
                    'title' => 'Surgeon',
                    'doctor' => [
                        'license_number' => 'LIC-SUR-001',
                        'specialization' => 'General Surgery',
                        'bio' => 'Specialist in general surgical procedures.',
                    ],
                ],
                [
                    'number' => 'EMP-0026',
                    'name' => 'Farah Amr',
                    'email' => 'doctor.internal@hms.test',
                    'department' => 'IM',
                    'position' => 'DOCTOR',
                    'parent' => 'EMP-0010',
                    'gender' => 'female',
                    'title' => 'Internal Medicine Physician',
                    'doctor' => [
                        'license_number' => 'LIC-IM-001',
                        'specialization' => 'Internal Medicine',
                        'bio' => 'Specialist in internal medicine.',
                    ],
                ],
                [
                    'number' => 'EMP-0027',
                    'name' => 'Omar Ashraf',
                    'email' => 'doctor.pediatrics@hms.test',
                    'department' => 'PED',
                    'position' => 'DOCTOR',
                    'parent' => 'EMP-0011',
                    'gender' => 'male',
                    'title' => 'Pediatrician',
                    'doctor' => [
                        'license_number' => 'LIC-PED-001',
                        'specialization' => 'Pediatrics',
                        'bio' => 'Specialist in pediatric care.',
                    ],
                ],

                // Nursing and pharmacy
                [
                    'number' => 'EMP-0028',
                    'name' => 'Mariam Nader',
                    'email' => 'nurse1@hms.test',
                    'department' => 'NUR',
                    'position' => 'NURSE',
                    'parent' => 'EMP-0012',
                    'gender' => 'female',
                    'title' => 'Registered Nurse',
                ],
                [
                    'number' => 'EMP-0029',
                    'name' => 'Nada Hany',
                    'email' => 'nurse2@hms.test',
                    'department' => 'NUR',
                    'position' => 'NURSE',
                    'parent' => 'EMP-0012',
                    'gender' => 'female',
                    'title' => 'Registered Nurse',
                ],
                [
                    'number' => 'EMP-0030',
                    'name' => 'Hany Mahmoud',
                    'email' => 'pharmacist@hms.test',
                    'department' => 'PHARM',
                    'position' => 'PHARMACIST',
                    'parent' => 'EMP-0013',
                    'gender' => 'male',
                    'title' => 'Pharmacist',
                ],

                // Other medical departments
                [
                    'number' => 'EMP-0031',
                    'name' => 'Nour Tarek',
                    'email' => 'lab.specialist@hms.test',
                    'department' => 'LAB',
                    'position' => 'SUPERVISOR',
                    'parent' => 'EMP-0014',
                    'gender' => 'female',
                    'title' => 'Laboratory Supervisor',
                ],
                [
                    'number' => 'EMP-0032',
                    'name' => 'Amr Sameh',
                    'email' => 'radiology.specialist@hms.test',
                    'department' => 'RAD',
                    'position' => 'SUPERVISOR',
                    'parent' => 'EMP-0015',
                    'gender' => 'male',
                    'title' => 'Radiology Supervisor',
                ],
                [
                    'number' => 'EMP-0033',
                    'name' => 'Dalia Mostafa',
                    'email' => 'physiotherapy.staff@hms.test',
                    'department' => 'PHYS',
                    'position' => 'TEAM_LEADER',
                    'parent' => 'EMP-0016',
                    'gender' => 'female',
                    'title' => 'Physiotherapy Team Leader',
                ],
            ];

            $createdEmployees = [];

            foreach ($employees as $data) {
                $user = User::query()->firstOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'password' => Hash::make('Password@123'),
                    ]
                );

                $existing = Employee::query()
                    ->where('employee_number', $data['number'])
                    ->first();

                if ($existing) {
                    $employee = $existing;
                } else {
                    $attributes = [
                        'user_id' => $user->id,
                        'department_id' => $departments[$data['department']],
                        'job_position_id' => $positions[$data['position']],
                        'employee_number' => $data['number'],
                        'name' => $data['name'],
                        'phone' => '+201000000000',
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'date_of_birth' => '1990-01-15',
                        'national_id' => '29901010000000' . substr($data['number'], -2),
                        'address' => 'Cairo, Egypt',
                        'hire_date' => '2024-01-01',
                        'job_title' => $data['title'],
                        'is_active' => true,
                        'created_by' => $creator->id,
                    ];

                    $employee = new Employee($attributes);

                    if ($data['parent'] === null) {
                        $employee->saveAsRoot();

                        $employee->refresh();

                        if (!$employee->getLft() || !$employee->getRgt()) {
                            throw new \RuntimeException(
                                "Root employee was created without NestedSet boundaries: {$data['number']}"
                            );
                        }
                    } else {
                        $parent = Employee::query()
                            ->where('employee_number', $data['parent'])
                            ->firstOrFail();

                        $employee->appendToNode($parent)->save();
                    }
                }

                $createdEmployees[$data['number']] = $employee;

                if (isset($data['doctor'])) {
                    DoctorProfile::query()->updateOrCreate(
                        ['employee_id' => $employee->id],
                        $data['doctor']
                    );
                }
            }
        });
    }
}
