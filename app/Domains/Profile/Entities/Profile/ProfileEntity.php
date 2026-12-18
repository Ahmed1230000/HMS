<?php

namespace App\Domains\Profile\Entities\Profile;

class ProfileEntity
{
    public function __construct(
        // User information
        public readonly int $userId,
        public readonly string $name,
        public readonly string $loginEmail,
        public readonly ?string $emailVerifiedAt = null,
        public readonly ?string $accountCreatedAt = null,
        public readonly array $roles = [],

        // Employee information
        public readonly ?int $employeeId = null,
        public readonly ?string $employeeName = null,
        public readonly ?string $employeeEmail = null,
        public readonly ?string $employeeNumber = null,
        public readonly ?string $phone = null,
        public readonly ?string $gender = null,
        public readonly ?string $dateOfBirth = null,
        public readonly ?string $nationalId = null,
        public readonly ?string $address = null,
        public readonly ?string $hireDate = null,
        public readonly ?string $jobTitle = null,
        public readonly ?bool $isActive = null,

        // Department information
        public readonly ?string $departmentName = null,
        public readonly ?string $departmentCode = null,

        // Job position information
        public readonly ?string $jobPositionName = null,
        public readonly ?string $jobPositionCode = null,
        public readonly ?string $jobPositionLevel = null,

        // Doctor information
        public readonly ?string $licenseNumber = null,
        public readonly ?string $doctorSpecialization = null,
        public readonly ?string $doctorBio = null,
    ) {}


    public static function reconstitute(array $data)
    {
        return new self(
            userId: $data['user_id'],
            name: $data['name'],
            loginEmail: $data['login_email'],
            emailVerifiedAt: $data['email_verified_at'] ?? null,
            accountCreatedAt: $data['account_created_at'] ?? null,
            roles: $data['roles'] ?? [],

            employeeId: $data['employee_id'] ?? null,
            employeeName: $data['employee_name'] ?? null,
            employeeEmail: $data['employee_email'] ?? null,
            employeeNumber: $data['employee_number'] ?? null,
            phone: $data['phone'] ?? null,
            gender: $data['gender'] ?? null,
            dateOfBirth: $data['date_of_birth'] ?? null,
            nationalId: $data['national_id'] ?? null,
            address: $data['address'] ?? null,
            hireDate: $data['hire_date'] ?? null,
            jobTitle: $data['job_title'] ?? null,
            isActive: $data['is_active'] ?? null,

            departmentName: $data['department_name'] ?? null,
            departmentCode: $data['department_code'] ?? null,

            jobPositionName: $data['job_position_name'] ?? null,
            jobPositionCode: $data['job_position_code'] ?? null,
            jobPositionLevel: $data['job_position_level'] ?? null,

            licenseNumber: $data['license_number'] ?? null,
            doctorSpecialization: $data['doctor_specialization'] ?? null,
            doctorBio: $data['doctor_bio'] ?? null,
        );
    }
    public function toArray(): array
    {
        return [
            'userId' => $this->userId,
            'name' => $this->name,
            'loginEmail' => $this->loginEmail,
            'emailVerifiedAt' => $this->emailVerifiedAt,
            'accountCreatedAt' => $this->accountCreatedAt,
            'roles' => $this->roles,

            'employeeId' => $this->employeeId,
            'employeeName' => $this->employeeName,
            'employeeEmail' => $this->employeeEmail,
            'employeeNumber' => $this->employeeNumber,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'dateOfBirth' => $this->dateOfBirth,
            'nationalId' => $this->nationalId,
            'address' => $this->address,
            'hireDate' => $this->hireDate,
            'jobTitle' => $this->jobTitle,
            'isActive' => $this->isActive,

            'departmentName' => $this->departmentName,
            'departmentCode' => $this->departmentCode,

            'jobPositionName' => $this->jobPositionName,
            'jobPositionCode' => $this->jobPositionCode,
            'jobPositionLevel' => $this->jobPositionLevel,

            'licenseNumber' => $this->licenseNumber,
            'doctorSpecialization' => $this->doctorSpecialization,
            'doctorBio' => $this->doctorBio,
        ];
    }
}
