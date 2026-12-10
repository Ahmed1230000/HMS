<?php

namespace App\Domains\User\UseCases\getDirectPermissionsUseCase;

use App\Domains\User\DTOs\User\ListUserDTO;
use App\Domains\User\Entities\User\UserEntity;
use App\Domains\User\Repositories\Contracts\User\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class getDirectPermissionsUseCase
{
    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Handle
    |--------------------------------------------------------------------------
    */

    public function execute(int $userId): array
    {
        return $this->repository->getDirectPermissions($userId);
    }
}
