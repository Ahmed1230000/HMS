<?php

namespace App\Domains\Department\UseCases\GetDepartmentUseCase;

use App\Domains\Department\Repositories\Contracts\Department\DepartmentRepositoryInterface;


class GetDepartmentUseCase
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

        return $this->repository->getDepartment();
    }
}
