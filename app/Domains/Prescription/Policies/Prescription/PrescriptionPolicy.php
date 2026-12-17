<?php

namespace App\Domains\Prescription\Policies\Prescription;

use App\Models\User;
use App\Models\Prescription;

class PrescriptionPolicy
{
    public function viewAny(
        User $user
    ): bool {

        return $user->hasPermissionTo('index-prescription');
    }

    public function view(
        User $user,
        Prescription $prescription
    ): bool {

        return $user->hasPermissionTo('show-prescription');
    }

    public function create(
        User $user
    ): bool {

        return $user->hasPermissionTo('store-prescription');
    }

    public function update(
        User $user,
        Prescription $prescription
    ): bool {

        return $user->hasPermissionTo('update-prescription');
    }

    public function delete(
        User $user,
        Prescription $prescription
    ): bool {

        return $user->hasPermissionTo('delete-prescription');
    }

    public function restore(
        User $user,
        Prescription $prescription
    ): bool {

        return false;
    }

    public function forceDelete(
        User $user,
        Prescription $prescription
    ): bool {

        return false;
    }
}
