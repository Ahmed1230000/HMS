<?php

namespace App\Infrastructure\QueryBuilder\JobPositions;

use App\Infrastructure\BaseQueryBuilder;
use App\Models\JobPosition;
use Illuminate\Support\Facades\DB;

class JobPositionsQuery extends BaseQueryBuilder
{
    protected string $model = JobPosition::class;

    public function getJobPositions(): array
    {
        return $this->query('job_positions')
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
    }

    public function getjobPositionsManager(): array
    {
        return $this->query()
            ->where('level', 'manager')
            ->pluck('name', 'id')
            ->toArray();
    }

    public function isDoctor(int $jobPositionId)
    {
        return $this->query()->whereKey($jobPositionId)->where('code', 'DOCTOR')->exists();
    }
}
