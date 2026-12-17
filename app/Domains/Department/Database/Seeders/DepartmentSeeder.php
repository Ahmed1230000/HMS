<?php

namespace App\Domains\Department\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\User;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public array $departments = [
        [
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'Human resources and employee management.',
        ],
        [
            'name' => 'Medical Affairs',
            'code' => 'MAFF',
            'description' => 'Medical Affairs Follow-up Department.',
        ],
        [
            'name' => 'Administration',
            'code' => 'ADMIN',
            'description' => 'Hospital administrative operations.',
        ],
        [
            'name' => 'Finance',
            'code' => 'FIN',
            'description' => 'Financial and accounting operations.',
        ],
        [
            'name' => 'Reception',
            'code' => 'REC',
            'description' => 'Patient reception and front desk services.',
        ],
        [
            'name' => 'Medical Records',
            'code' => 'MR',
            'description' => 'Medical records management.',
        ],
        [
            'name' => 'Cardiology',
            'code' => 'CARD',
            'description' => 'Cardiology medical department.',
        ],
        [
            'name' => 'Emergency',
            'code' => 'EMG',
            'description' => 'Emergency medical services.',
        ],
        [
            'name' => 'Surgery',
            'code' => 'SUR',
            'description' => 'Surgical services.',
        ],
        [
            'name' => 'Internal Medicine',
            'code' => 'IM',
            'description' => 'Internal medicine services.',
        ],
        [
            'name' => 'Pediatrics',
            'code' => 'PED',
            'description' => 'Pediatric medical services.',
        ],
        [
            'name' => 'Nursing',
            'code' => 'NUR',
            'description' => 'Nursing and patient care.',
        ],
        [
            'name' => 'Pharmacy',
            'code' => 'PHARM',
            'description' => 'Pharmacy and medication management.',
        ],
        [
            'name' => 'Laboratory',
            'code' => 'LAB',
            'description' => 'Laboratory and diagnostic testing.',
        ],
        [
            'name' => 'Radiology',
            'code' => 'RAD',
            'description' => 'Medical imaging and radiology.',
        ],
        [
            'name' => 'Physiotherapy',
            'code' => 'PHYS',
            'description' => 'Physical therapy and rehabilitation.',
        ],
        [
            'name' => 'Inventory',
            'code' => 'INV',
            'description' => 'Hospital inventory management.',
        ],
        [
            'name' => 'Maintenance',
            'code' => 'MAINT',
            'description' => 'Facilities and equipment maintenance.',
        ],
        [
            'name' => 'Security',
            'code' => 'SEC',
            'description' => 'Hospital security operations.',
        ],
        [
            'name' => 'Housekeeping',
            'code' => 'HOUSE',
            'description' => 'Cleaning and housekeeping services.',
        ],
        [
            'name' => 'Ambulance',
            'code' => 'AMB',
            'description' => 'Ambulance and emergency transport services.',
        ],
    ];
    public function run(): void
    {

        $user = User::where('email', 'super_admin@gmail.com')->firstOrFail();

        foreach ($this->departments as $department) {
            $record = Department::withTrashed()->firstOrCreate(

                ['code' => $department['code']],
                [
                    'name'        => $department['name'],
                    'description' => $department['description'],
                    'created_by'  => $user->id,
                ]
            );

            if ($record->trashed()) {
                $record->restore();
            }
        }
    }
}
