<?php

namespace App\Domains\Profile\Repositories\Contracts\Profile;

use App\Domains\Profile\Entities\Profile\ProfileEntity;

interface ProfileRepositoryInterface
{
    /**
     * Implement Your Entity And Enjoy Develop
     * Define your contract.
     * The implementation depends on your business rules.
     */

    public function profile(int $userId): ?ProfileEntity;
}
