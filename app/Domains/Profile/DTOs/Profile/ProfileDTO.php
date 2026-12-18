<?php

namespace App\Domains\Profile\DTOs\Profile;

class ProfileDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly string $name,
        public readonly string $loginEmail,
        public readonly ?string $emailVerifiedAt,
        public readonly ?string $accountCreatedAt,

        public readonly ?array $employee = null,
        public readonly ?array $department = null,
        public readonly ?array $jobPosition = null,
        public readonly ?array $doctorProfile = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['id'],
            name: $data['name'],
            loginEmail: $data['email'],
            emailVerifiedAt: $data['email_verified_at'] ?? null,
            accountCreatedAt: $data['created_at'] ?? null,

            employee: $data['employee'] ?? null,
            department: $data['employee']['department'] ?? null,
            jobPosition: $data['employee']['job_position'] ?? null,
            doctorProfile: $data['employee']['doctor_profile'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'name' => $this->name,
            'login_email' => $this->loginEmail,
            'email_verified_at' => $this->emailVerifiedAt,
            'account_created_at' => $this->accountCreatedAt,

            'employee' => $this->employee,
            'department' => $this->department,
            'job_position' => $this->jobPosition,
            'doctor_profile' => $this->doctorProfile,
        ];
    }
}
