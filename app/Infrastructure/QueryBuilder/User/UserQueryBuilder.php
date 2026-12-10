<?php

namespace App\Infrastructure\QueryBuilder\User;

use App\Infrastructure\BaseQueryBuilder;
use App\Models\User;

class UserQueryBuilder extends BaseQueryBuilder
{
    protected string $model = User::class;

    protected array $allowedIncludes = [
        //
    ];

    protected array $allowedFilters = [
        //
    ];

    protected array $allowedSorts = [
        //
    ];

    public function getDirectPermissions(int $userId):array
    {
        return $this->query()->findOrFail($userId)->getDirectPermissions()->pluck('id')->toArray();
    }
}
