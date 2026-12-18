<?php

namespace App\Domains\Profile\Mapper;

use App\Domains\Profile\Entities\Profile\ProfileEntity;
use App\Models\User;

class ProfileMapper
{
    public function toEntity(User $user): ProfileEntity
    {
        $employee = $user->employee;
        $jobPosition = $employee?->jobPosition;
        $doctorProfile = $employee?->doctorProfile;
        $department = $employee?->department;


        return ProfileEntity::reconstitute([
            // User
            'user_id' => $user->id,
            'name' => $user->name,
            'login_email' => $user->email,
            'email_verified_at' => $user->email_verified_at?->toDateTimeString(),
            'account_created_at' => $user->created_at?->toDateTimeString(),
            'roles' => $user->getRoleNames()->toArray(),

            // Employee
            'employee_id' => $employee?->id,
            'employee_name' => $employee?->name,
            'employee_email' => $employee?->email,
            'employee_number' => $employee?->employee_number,
            'phone' => $employee?->phone,
            'gender' => $employee?->gender,
            'date_of_birth' => $employee?->date_of_birth,
            'national_id' => $employee?->national_id,
            'address' => $employee?->address,
            'hire_date' => $employee?->hire_date,
            'job_title' => $employee?->job_title,
            'is_active' => $employee?->is_active,

            // Department
            'department_name' => $department?->name,
            'department_code' => $department?->code,

            // Job Position
            'job_position_name' => $jobPosition?->name,
            'job_position_code' => $jobPosition?->code,
            'job_position_level' => $jobPosition?->level,

            // Doctor
            'license_number' => $doctorProfile?->license_number,
            'doctor_specialization' => $doctorProfile?->specialization,
            'doctor_bio' => $doctorProfile?->bio,
        ]);
    }
}
