<?php

namespace App\Domains\MedicalRecord\Policies\MedicalRecord;

use App\Models\User;
use App\Models\MedicalRecord;

class MedicalRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-medical-record');
    }

    public function view(
        User $user,
        MedicalRecord $medicalRecord
    ): bool {
        return $user->hasPermissionTo('show-medical-record');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-medical-record');
    }

    public function update(
        User $user,
        MedicalRecord $medicalRecord
    ): bool {
        return $user->hasPermissionTo('update-medical-record');
    }

    public function delete(
        User $user,
        MedicalRecord $medicalRecord
    ): bool {
        return $user->hasPermissionTo('delete-medical-record');
    }

    public function restore(
        User $user,
        MedicalRecord $medicalRecord
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        MedicalRecord $medicalRecord
    ): bool {
        return false;
    }
}
