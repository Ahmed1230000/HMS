<?php

namespace App\Domains\Employee\Services\Employee;

use App\Models\Employee;
use App\Models\JobPosition;
use DomainException;

class EmployeeHierarchyService
{
    public function isRootPosition(int $positionId): bool
    {
        return (bool) JobPosition::query()
            ->findOrFail($positionId)
            ->is_root;
    }

    public function validateRootAvailability(int $jobPositionId): void
    {
        if (!$this->isRootPosition($jobPositionId)) {
            return;
        }

        $rootExists = Employee::query()
            ->where('job_position_id', $jobPositionId)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->exists();

        if ($rootExists) {
            throw new DomainException(
                'An employee already exists for this root position.'
            );
        }
    }

    public function validateParent(int $parentId): void
    {
        $parentExists = Employee::query()
            ->whereKey($parentId)
            ->where('is_active', true)
            ->exists();

        if (!$parentExists) {
            throw new DomainException(
                'The specified parent employee does not exist or is not active.'
            );
        }
    }

    public function validateHierarchy(
        int $jobPositionId,
        ?int $parentId
    ): void {
        $isRoot = $this->isRootPosition($jobPositionId);

        if ($isRoot && $parentId !== null) {
            throw new DomainException(
                'Root positions cannot have a parent employee.'
            );
        }

        if (!$isRoot && $parentId === null) {
            throw new DomainException(
                'A parent employee is required for this job position.'
            );
        }

        if ($isRoot) {
            $this->validateRootAvailability($jobPositionId);
            return;
        }

        $this->validateParent($parentId);
    }
}
