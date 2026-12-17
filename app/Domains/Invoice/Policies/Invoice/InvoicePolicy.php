<?php

namespace App\Domains\Invoice\Policies\Invoice;

use App\Models\User;
use App\Models\Invoice;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('index-invoice');
    }

    public function view(
        User $user,
        Invoice $invoice
    ): bool {
        return $user->hasPermissionTo('show-invoice');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('store-invoice');
    }

    public function update(
        User $user,
        Invoice $invoice
    ): bool {
        return $user->hasPermissionTo('update-invoice');
    }

    public function delete(
        User $user,
        Invoice $invoice
    ): bool {
        return $user->hasPermissionTo('delete-invoice');
    }

    public function restore(
        User $user,
        Invoice $invoice
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Invoice $invoice
    ): bool {
        return false;
    }
}
