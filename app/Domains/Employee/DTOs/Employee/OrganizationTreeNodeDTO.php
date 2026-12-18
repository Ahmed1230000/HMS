<?php

namespace App\Domains\Employee\DTOs\Employee;

class OrganizationTreeNodeDTO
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
        public array $children = [],
    ) {}
}
