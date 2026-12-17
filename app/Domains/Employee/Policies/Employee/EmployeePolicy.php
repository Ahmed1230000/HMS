<?php

namespace App\Domains\Employee\Policies\Employee;

use App\Models\User;
use App\Models\Employee;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-employee');
    }

    public function view(
        User $user,
        Employee $employee
    ): bool {
        return $user->hasPermissionTo('show-employee');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-employee');
    }

    public function update(
        User $user,
        Employee $employee
    ): bool {
        return $user->hasPermissionTo('update-employee');
    }

    public function delete(
        User $user,
        Employee $employee
    ): bool {
        return $user->hasPermissionTo('delete-employee');
    }

    public function restore(
        User $user,
        Employee $employee
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Employee $employee
    ): bool {
        return false;
    }
}
