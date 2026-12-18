<?php

namespace App\Domains\Profile\UseCases\GetProfileUseCase;

use App\Domains\Profile\Repositories\Contracts\Profile\ProfileRepositoryInterface;


class GetProfileUseCase
{
    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct(
        private ProfileRepositoryInterface $repository
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Handle
    |--------------------------------------------------------------------------
    */

    public function execute(int $userId)
    {
        return $this->repository->profile($userId);
    }
}
