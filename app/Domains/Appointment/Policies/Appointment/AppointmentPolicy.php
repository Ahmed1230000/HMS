<?php

namespace App\Domains\Appointment\Policies\Appointment;

use App\Models\User;
use App\Models\Appointment;

class AppointmentPolicy
{
    /**
     * Determine whether any appointments can be viewed.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-appointment');
    }

    /**
     * Determine whether the appointment can be viewed.
     */
    public function view(
        User $user,
        Appointment $appointment
    ): bool {
        return $user->hasPermissionTo('show-appointment');
    }

    /**
     * Determine whether appointments can be created.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-appointment');
    }

    /**
     * Determine whether the appointment can be updated.
     */
    public function update(
        User $user,
        Appointment $appointment
    ): bool {
        return $user->hasPermissionTo('update-appointment');
    }

    /**
     * Determine whether the appointment can be deleted.
     */
    public function delete(
        User $user,
        Appointment $appointment
    ): bool {
        return $user->hasPermissionTo('delete-appointment');
    }

    /**
     * Determine whether the appointment can be restored.
     */
    public function restore(
        User $user,
        Appointment $appointment
    ): bool {
        return false;
    }

    /**
     * Determine whether the appointment can be permanently deleted.
     */
    public function forceDelete(
        User $user,
        Appointment $appointment
    ): bool {
        return false;
    }
}
