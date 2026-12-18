<?php

namespace App\Domains\Profile\Repositories\Eloquent\Profile;

use App\Domains\Profile\Entities\Profile\ProfileEntity;
use App\Domains\Profile\Mapper\ProfileMapper;
use App\Domains\Profile\Repositories\Contracts\Profile\ProfileRepositoryInterface;
use App\Infrastructure\QueryBuilder\Profile\ProfileQueryBuilder;

class ProfileEloquentRepository implements ProfileRepositoryInterface
{
    public function __construct(
        private ProfileQueryBuilder $queryBuilder,
        private ProfileMapper $mapper,
    ) {}

    public function profile(int $userId): ?ProfileEntity
    {
        $user = $this->queryBuilder->profile($userId);

        if (!$user) {
            return null;
        }

        return $this->mapper->toEntity($user);
    }
}
