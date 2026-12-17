<?php

namespace App\Infrastructure\QueryBuilder\Department;

use App\Infrastructure\BaseQueryBuilder;
use App\Models\Department;

class DepartmentQueryBuilder extends BaseQueryBuilder
{
    protected string $model = Department::class;

    protected array $allowedIncludes = [
        'creator'
    ];

    protected array $allowedFilters = [
        //
    ];

    protected array $allowedSorts = [
        //
    ];

    public function getDepartmentsListByName(): array
    {
        return $this->query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
    }

    public function getDepartment()
    {
        return $this->query()->where('is_active', true)->orderBy('name')->get()->toArray();
    }
}
