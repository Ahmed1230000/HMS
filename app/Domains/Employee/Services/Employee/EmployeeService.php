<?php

namespace App\Domains\Employee\Services\Employee;

use App\Models\Employee;
use App\Models\JobPosition;

class EmployeeHierarchyService
{
    public function isRootPosition(int $positionId)
    {
        $position = JobPosition::query()->findOrFail($positionId);

        return $position->is_root;
    }

    public function validateRootAvailability(int $jobPositionId)
    {
        $isRoot = $this->isRootPosition($jobPositionId);

        if (!$isRoot) {
            return;
        }

        $rootexists = Employee::query()
            ->where('job_position_id', $jobPositionId)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->exists();

        if ($rootexists) {
            throw new \Exception("A employee already exists for this job position.");
        }
    }

    public function validateParent(int $parentId)
    {
        $parentExists = Employee::query()
            ->whereKey($parentId)
            ->where('is_active', true)
            ->exists();

        if (!$parentExists) {
            throw new \Exception("The specified parent employee does not exist or is not active.");
        }
    }
}
