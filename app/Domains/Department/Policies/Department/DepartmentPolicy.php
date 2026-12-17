<?php

namespace App\Domains\Department\Policies\Department;

use App\Models\User;
use App\Models\Department;

class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-department');
    }

    public function view(
        User $user,
        Department $department
    ): bool {
        return $user->hasPermissionTo('show-department');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-department');
    }

    public function update(
        User $user,
        Department $department
    ): bool {
        return $user->hasPermissionTo('update-department');
    }

    public function delete(
        User $user,
        Department $department
    ): bool {
        return $user->hasPermissionTo('delete-department');
    }

    public function restore(
        User $user,
        Department $department
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Department $department
    ): bool {
        return false;
    }
}
