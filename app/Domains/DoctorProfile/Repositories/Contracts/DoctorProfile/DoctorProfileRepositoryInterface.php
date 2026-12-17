<?php

namespace App\Domains\DoctorProfile\Repositories\Contracts\DoctorProfile;

use App\Models\DoctorProfile;

interface DoctorProfileRepositoryInterface
{
    public function save(int $employeeId, array $data): DoctorProfile;

    public function update(int $employeeId, array $data): DoctorProfile;
}
