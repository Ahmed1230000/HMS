<?php

namespace App\Domains\Employee\Repositories\Eloquent\Employee;

use App\Domains\Employee\DTOs\Employee\EmployeeListDTO;
use App\Domains\Employee\DTOs\Employee\EmployeeShowDTO;
use App\Domains\Employee\Entities\Employee\EmployeeEntity;
use App\Domains\Employee\Mapper\EmployeeMapper;
use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;
use App\Infrastructure\QueryBuilder\Employee\EmployeeQueryBuilder;
use App\Infrastructure\QueryBuilder\JobPositions\JobPositionsQuery;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeEloquentRepository implements EmployeeRepositoryInterface
{
    public function index()
    {
        return (new EmployeeQueryBuilder)
            ->queryIndex()
            ->paginate(10)
            ->through(
                fn($employee) => EmployeeListDTO::fromArray([
                    'id'              => $employee->id,
                    'name'            => $employee->name,
                    'employee_number' => $employee->employee_number,
                    'job_title'       => $employee->job_title,
                    'phone'           => $employee->phone,
                    'is_active'       => $employee->is_active,
                ])
            );
    }

    public function show(int $id)
    {
        $employee = (new EmployeeQueryBuilder)
            ->queryShow($id);

        return EmployeeShowDTO::fromArray([
            'id'                => $employee->id,
            'name'              => $employee->name,
            'user_id'           => $employee->user_id,
            'employee_number'   => $employee->employee_number,
            'phone'             => $employee->phone,
            'email'             => $employee->email,
            'gender'            => $employee->gender,
            'date_of_birth'     => $employee->date_of_birth,
            'national_id'       => $employee->national_id,
            'address'           => $employee->address,
            'hire_date'         => $employee->hire_date,
            'department_id'     => $employee->department_id,
            'job_position_id'   => $employee->job_position_id,
            'department_name'   => $employee->department->name ?? null,
            'job_position_name' => $employee->jobPosition->name ?? null,
            'job_title'         => $employee->job_title,
            'is_active'         => $employee->is_active,
            'user_name'         => $employee->user?->name ?? '',
            'user_email'        => $employee->user->email ?? '',
            'creator_name'      => $employee->creator?->name ?? '',
            'created_at'        => $employee->created_at,
            'updated_at'        => $employee->updated_at,
        ]);
    }

    public function create(EmployeeEntity $employeeEntity): EmployeeEntity
    {
        $employee = [
            'user_id'                => $employeeEntity->user_id,
            'department_id'          => $employeeEntity->department_id,
            'job_position_id'        => $employeeEntity->job_position_id,
            'parent_id'              => $employeeEntity->parent_id,
            'employee_number'        => $employeeEntity->employee_number,
            'name'                   => $employeeEntity->name,
            'phone'                  => $employeeEntity->phone,
            'email'                  => $employeeEntity->email,
            'gender'                 => $employeeEntity->gender,
            'date_of_birth'          => $employeeEntity->date_of_birth,
            'national_id'            => $employeeEntity->national_id,
            'address'                => $employeeEntity->address,
            'hire_date'              => $employeeEntity->hire_date,
            'job_title'              => $employeeEntity->job_title,
            'is_active'              => $employeeEntity->is_active,
            'created_by'             => $employeeEntity->created_by,
        ];

        $newEmployee = new Employee($employee);

        if ($employeeEntity->parent_id === null) {
            $newEmployee->saveAsRoot();
        } else {
            $parent = Employee::findOrFail($employeeEntity->parent_id);
            $newEmployee->appendToNode($parent)->save();
        }

        return EmployeeMapper::toEntity($newEmployee);
    }

    public function update(EmployeeEntity $employeeEntity): EmployeeEntity
    {
        return DB::transaction(function () use ($employeeEntity) {

            $employee = Employee::findOrFail($employeeEntity->id);

            // Move employee in Nested Set tree
            if ($employeeEntity->parent_id === null) {
                $employee->saveAsRoot();
            } else {
                $newParent = Employee::findOrFail(
                    $employeeEntity->parent_id
                );

                // Prevent moving employee under itself or its descendants
                if (
                    $newParent->id === $employee->id ||
                    $newParent->isDescendantOf($employee)
                ) {
                    throw new \DomainException(
                        'Invalid employee hierarchy.'
                    );
                }

                $employee->appendToNode($newParent)->save();
            }

            // Update employee work information
            $employee->update([
                'department_id'   => $employeeEntity->department_id,
                'job_position_id' => $employeeEntity->job_position_id,
                'job_title'       => $employeeEntity->job_title,
                'employee_number' => $employeeEntity->employee_number,
                'is_active'       => $employeeEntity->is_active,
            ]);

            return EmployeeMapper::toEntity($employee->fresh());
        });
    }

    public function delete(int $id): void
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();
    }
    public function find(int $id): EmployeeEntity
    {
        $employee = Employee::findOrFail($id);
        return EmployeeMapper::toEntity($employee);
    }

    public function getJobPositions()
    {
        return (new JobPositionsQuery)
            ->getJobPositions();
    }

    public function getManagerEmployees()
    {
        return (new EmployeeQueryBuilder)
            ->getManagerEmployees();
    }

    public function getAvailableManagersForUpdate(int $epmloyeeId)
    {
        return (new EmployeeQueryBuilder)
            ->getAvailableManagersForUpdate($epmloyeeId);
    }

    public function findByDoctor(int $id): ?EmployeeEntity
    {
        $doctor = (new EmployeeQueryBuilder)->findByDoctor($id);

        if (!$doctor) {
            return null;
        }
        return EmployeeMapper::toEntity($doctor);
    }
    public function getDoctors()
    {
        return (new EmployeeQueryBuilder)->getDoctors();
    }

    public function getDoctorsCount()
    {
        return (new EmployeeQueryBuilder)->getDoctorsCount();
    }
}
