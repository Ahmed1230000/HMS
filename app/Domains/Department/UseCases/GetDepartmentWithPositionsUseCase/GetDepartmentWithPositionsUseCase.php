<?php

namespace App\Domains\Department\UseCases\GetDepartmentWithPositionsUseCase;

use App\Domains\Department\Repositories\Contracts\Department\DepartmentRepositoryInterface;


class GetDepartmentWithPositionsUseCase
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

        return $this->repository->getDepartmentWithPositions();
    }
}
