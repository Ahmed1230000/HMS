<?php

namespace App\Domains\Employee\UseCases\ListAvailableManagersForUpdateUseCase;

use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;


class ListAvailableManagersForUpdateUseCase
{
    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct(
        private EmployeeRepositoryInterface $repository
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Handle
    |--------------------------------------------------------------------------
    */

    public function execute(int $employeeId)
    {
        return $this->repository->getAvailableManagersForUpdate($employeeId);
    }
}
