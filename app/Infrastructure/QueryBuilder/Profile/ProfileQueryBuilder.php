<?php

namespace App\Infrastructure\QueryBuilder\Profile;

use App\Infrastructure\BaseQueryBuilder;
use App\Models\User;

class ProfileQueryBuilder extends BaseQueryBuilder
{
    protected string $model = User::class;

    protected array $allowedIncludes = [
        'employee',
        'employee.department',
        'employee.jobPosition',
        'employee.doctorProfile',

    ];

    protected array $allowedFilters = [
        //
    ];

    protected array $allowedSorts = [
        //
    ];

    public function profile(int $userId): ?User
    {
        return $this->query()
            ->select([
                'id',
                'name',
                'email',
                'email_verified_at',
                'created_at',
            ])
            ->with([
                'employee' => fn($query) => $query->select([
                    'id',
                    'user_id',
                    'department_id',
                    'job_position_id',
                    'employee_number',
                    'name',
                    'email',
                    'phone',
                    'gender',
                    'date_of_birth',
                    'national_id',
                    'address',
                    'hire_date',
                    'job_title',
                    'is_active',
                ]),

                'employee.department' => fn($query) => $query->select([
                    'id',
                    'name',
                    'code',
                ]),

                'employee.jobPosition' => fn($query) => $query->select([
                    'id',
                    'name',
                    'code',
                    'level',
                ]),

                'employee.doctorProfile' => fn($query) => $query->select([
                    'employee_id',
                    'license_number',
                    'specialization',
                    'bio',
                ]),
            ])
            ->find($userId);
    }
}
