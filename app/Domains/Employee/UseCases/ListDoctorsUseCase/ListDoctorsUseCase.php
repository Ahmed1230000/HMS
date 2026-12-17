<?php

namespace App\Domains\Employee\UseCases\ListDoctorsUseCase;

use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;


class ListDoctorsUseCase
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
        return $this->repository->getDoctors();
    }
}
