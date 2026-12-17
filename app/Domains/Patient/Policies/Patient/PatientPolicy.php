<?php

namespace App\Domains\Patient\Policies\Patient;

use App\Models\User;
use App\Models\Patient;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-patient');
    }

    public function view(
        User $user,
        Patient $patient
    ): bool {
        return $user->hasPermissionTo('show-patient');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-patient');
    }

    public function update(
        User $user,
        Patient $patient
    ): bool {
        return $user->hasPermissionTo('update-patient');
    }

    public function delete(
        User $user,
        Patient $patient
    ): bool {
        return $user->hasPermissionTo('delete-patient');
    }

    public function restore(
        User $user,
        Patient $patient
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Patient $patient
    ): bool {
        return false;
    }
}
