<?php

namespace App\Domains\Employee\DTOs\Employee;

class TeamMemberDTO
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parentId,
        public readonly string $name,
        public readonly string $employeeNumber,
        public readonly ?string $jobTitle,
        public readonly ?string $phone,
        public readonly bool $isActive,
        public readonly ?string $userEmail,
        public readonly ?string $departmentName,
        public readonly ?string $jobPositionName,
        public readonly ?string $jobPositionLevel,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            parentId: isset($data['parent_id'])
                ? (int) $data['parent_id']
                : null,
            name: $data['name'],
            employeeNumber: $data['employee_number'],
            jobTitle: $data['job_title'] ?? null,
            phone: $data['phone'] ?? null,
            isActive: (bool) $data['is_active'],
            userEmail: $data['user_email'] ?? null,
            departmentName: $data['department_name'] ?? null,
            jobPositionName: $data['job_position_name'] ?? null,
            jobPositionLevel: $data['job_position_level'] ?? null,
        );
    }
}
