<?php

namespace App\Domains\Employee\DTOs\Employee;


class OrganizationTreeDTO
{
    public function __construct(
        public readonly array $roots,
        public readonly int $totalEmployees,
    ) {}
}
