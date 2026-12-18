<?php

namespace App\Infrastructure\QueryBuilder\Employee;

use App\Infrastructure\BaseQueryBuilder;
use App\Models\Employee;

class EmployeeQueryBuilder extends BaseQueryBuilder
{
    protected string $model = Employee::class;

    protected array $allowedIncludes = [
        'user',
        'creator',
        'department',
        'jobPosition',
    ];

    protected array $allowedFilters = [
        'name',
        'employee_number',
        'job_title',
        'phone',
    ];

    protected array $allowedSorts = [
        'name',
        'employee_number',
        'job_title',
        'created_at',
    ];

    public function queryIndex()
    {
        return $this->query()
            ->select([
                'employees.id',
                'employees.user_id',
                'employees.employee_number',
                'employees.name',
                'employees.job_title',
                'employees.phone',
                'employees.email',
                'employees.is_active',
                'employees.created_by',
            ])
            ->with([
                'user:id,name,email',
                'creator:id,name',
            ]);
    }

    public function queryShow(int $id)
    {
        return $this->query()
            ->select([
                'employees.id',
                'employees.user_id',
                'employees.employee_number',
                'employees.name',
                'employees.phone',
                'employees.email',
                'employees.gender',
                'employees.date_of_birth',
                'employees.national_id',
                'employees.address',
                'employees.hire_date',
                'employees.job_title',
                'employees.is_active',
                'employees.department_id',
                'employees.job_position_id',
                'employees.created_by',
                'employees.created_at',
                'employees.updated_at',
            ])
            ->with([
                'user:id,name,email',
                'creator:id,name',
                'department:id,name',
                'jobPosition:id,name',

            ])
            ->where('employees.id', $id)
            ->firstOrFail();
    }

    public function getManagerEmployees(): array
    {
        return $this->query()
            ->where('is_active', true)
            ->whereHas('jobPosition', function ($query) {
                $query->whereIn('level', ['manager', 'executive']);
            })
            ->with([
                'jobPosition:id,name,level',
                'department:id,name',
            ])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn($employee) => [

                $employee->id => $employee->name

                    . ' - ' . $employee->jobPosition->name

                    . ($employee->department

                        ? ' (' . $employee->department->name . ')'

                        : ' (Hospital-wide)'),
            ])
            ->toArray();
    }


    public function getAvailableManagersForUpdate(int $employeeId)
    {
        $employee = $this->query()->findOrFail($employeeId);

        return $this->query()
            ->where('is_active', true)

            ->where('id', '!=', $employeeId)

            ->whereNotDescendantOf($employee)

            ->whereHas('jobPosition', function ($query) {

                $query->whereIn('level', ['manager', 'executive']);
            })
            ->with(['jobPosition:id,name,level'])

            ->orderBy('name')

            ->get()

            ->mapWithKeys(fn($manager) => [
                $manager->id => $manager->name . ' - ' . $manager->jobPosition->name,
            ])->toArray();
    }

    public function findByDoctor(int $id)
    {
        return $this->query()->where('is_active', true)->whereKey($id)->whereHas('jobPosition', function ($query) {

            $query->where('code', 'DOCTOR');
        })->whereHas('doctorProfile')->first();
    }

    public function getDoctors()
    {
        return $this->query()->where('is_active', true)->whereHas('jobPosition', function ($query) {
            $query->where('code', 'DOCTOR');
        })->pluck('name', 'id')->toArray();
    }

    public function getDoctorsCount(): int
    {
        return $this->query()
            ->where('is_active', true)
            ->whereHas('jobPosition', function ($query) {
                $query->where('code', 'DOCTOR');
            })
            ->count();
    }

    public function queryMyTeam(int $managerId)
    {
        $manager = Employee::query()->findOrFail($managerId);

        return $manager->descendants()
            ->select([
                'employees.id',
                'employees.user_id',
                'employees.parent_id',
                'employees.department_id',
                'employees.job_position_id',
                'employees.employee_number',
                'employees.name',
                'employees.job_title',
                'employees.phone',
                'employees.is_active',
                'employees._lft',
            ])
            ->where('employees.is_active', true)
            ->with([
                'user:id,name,email',
                'department:id,name',
                'jobPosition:id,name,level',
            ])
            ->orderBy('employees._lft');
    }

    public function queryOrganizationTree()
    {
        return $this->query()
            ->select([
                'employees.id',
                'employees.user_id',
                'employees.parent_id',
                'employees.department_id',
                'employees.job_position_id',
                'employees.employee_number',
                'employees.name',
                'employees.job_title',
                'employees.phone',
                'employees.email',
                'employees.is_active',
                'employees._lft',
                'employees._rgt',
            ])
            ->with([
                'user:id,name,email',
                'department:id,name',
                'jobPosition:id,name,level',
            ])
            ->orderBy('employees._lft')
            ->get();
    }
}
