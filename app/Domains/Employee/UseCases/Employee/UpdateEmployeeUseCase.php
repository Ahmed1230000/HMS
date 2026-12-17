<?php

namespace App\Domains\Employee\UseCases\Employee;

use App\Domains\Employee\DTOs\Employee\EmployeeDTO;
use App\Domains\Employee\Entities\Employee\EmployeeEntity;
use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;

class UpdateEmployeeUseCase
{
    public function __construct(
        protected EmployeeRepositoryInterface $repository
    ) {}

    public function execute(
        EmployeeDTO $dto,
        EmployeeEntity $employeeEntity
    ): EmployeeEntity {
        $employeeEntity = $employeeEntity->update(
            department_id: $dto->department_id,
            job_position_id: $dto->job_position_id,
            parent_id: $dto->parent_id,
            job_title: $dto->job_title,
            is_active: $dto->is_active,
        );

        return $this->repository->update($employeeEntity);
    }
}
