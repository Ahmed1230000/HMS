<?php

namespace App\Domains\Employee\UseCases\ListJobPositionsUseCase;

use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;


class ListJobPositionsUseCase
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

    public function execute(): array
    {
        return $this->repository->getJobPositions();
    }
}
