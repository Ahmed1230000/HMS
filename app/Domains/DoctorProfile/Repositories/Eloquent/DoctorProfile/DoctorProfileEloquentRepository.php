<?php

namespace App\Domains\DoctorProfile\Repositories\Eloquent\DoctorProfile;

use App\Models\DoctorProfile;
use App\Domains\DoctorProfile\Repositories\Contracts\DoctorProfile\DoctorProfileRepositoryInterface;

class DoctorProfileEloquentRepository implements DoctorProfileRepositoryInterface
{
    public function save(int $employeeId, array $data): DoctorProfile
    {
        return DoctorProfile::create([
            'employee_id' => $employeeId,
            'license_number' => $data['license_number'],
            'specialization' => $data['specialization'],
            'bio' => $data['bio'] ?? null,
        ]);
    }

    public function update(int $employeeId, array $data): DoctorProfile
    {
        return DoctorProfile::updateOrCreate(
            ['employee_id' => $employeeId],
            [
                'license_number' => $data['license_number'],
                'specialization' => $data['specialization'],
                'bio' => $data['bio'] ?? null,
            ]
        );
    }
}
