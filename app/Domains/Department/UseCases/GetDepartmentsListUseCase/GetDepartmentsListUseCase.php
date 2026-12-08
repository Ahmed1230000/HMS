<?php

namespace App\Domains\Department\UseCases\GetDepartmentsListUseCase;

use App\Domains\Department\Repositories\Contracts\Department\DepartmentRepositoryInterface;


class GetDepartmentsListUseCase
{
    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct(
        private DepartmentRepositoryInterface $repository
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Handle
    |--------------------------------------------------------------------------
    */

    public function execute()
    {
        return $this->repository->listDepartmentsByName();
    }
}
