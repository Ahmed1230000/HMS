<?php

use App\Domains\Authorization\DTOs\Roles\SyncUserRolesDTO;
use App\Domains\Authorization\UseCases\ListRolesUseCase\ListRolesUseCase;
use App\Domains\Authorization\UseCases\SyncUserRolesUseCase\SyncUserRolesUseCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Roles')] class extends Component
{
    /*
    |--------------------------------------------------------------------------
    | Properties
    |--------------------------------------------------------------------------
    */

    public int $user_id;

    public array $selectedRoles = [];

    protected ListRolesUseCase $listRolesUseCase;

    protected SyncUserRolesUseCase $syncUserRolesUseCase;

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    public function boot(
        ListRolesUseCase $listRolesUseCase,
        SyncUserRolesUseCase $syncUserRolesUseCase
    ): void {
        $this->listRolesUseCase = $listRolesUseCase;

        $this->syncUserRolesUseCase = $syncUserRolesUseCase;
    }

    /*
    |--------------------------------------------------------------------------
    | Mount
    |--------------------------------------------------------------------------
    */

    public function mount(int $id): void
    {
        $this->user_id = $id;
        $this->authorize('manageRoles', $this->user_id);
    }

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    */

    #[Computed]
    public function roles()
    {
        return $this->listRolesUseCase->execute();
    }

    /*
    |--------------------------------------------------------------------------
    | Assign
    |--------------------------------------------------------------------------
    */

    public function assign(): void
    {
        $data = $this->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'selectedRoles' => [
                'array',
            ],

            'selectedRoles.*' => [
                'integer',
                'distinct',
                'exists:roles,id',
            ],
        ]);

        $dto = SyncUserRolesDTO::fromArray([
            'user_id' => $data['user_id'],
            'roles' => $data['selectedRoles'],
        ]);

        $this->syncUserRolesUseCase->execute($dto);

        session()->flash(
            'success',
            'User roles updated successfully.'
        );

        $this->redirectRoute('users.index');
    }
};
?>

<div class="max-w-5xl">

    <div class="mb-8 flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">

                Assign Roles

            </h1>

            <p class="mt-2 text-slate-500">

                Manage roles assigned to this user.

            </p>

        </div>

        <a
            href="{{ route('users.index') }}"
            wire:navigate
            class="rounded-lg border border-slate-300 px-5 py-2 text-slate-700 transition hover:bg-slate-100">

            Back

        </a>

    </div>

    <form wire:submit="assign">

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-8 py-6">

                <p class="text-sm font-medium text-slate-500">

                    User

                </p>

                <h2 class="mt-1 text-xl font-bold text-slate-800">

                    User #{{ $user_id }}

                </h2>

            </div>

            <div class="p-8">

                <div class="mb-6">

                    <h3 class="text-lg font-semibold text-slate-800">

                        Roles

                    </h3>

                    <p class="mt-1 text-sm text-slate-500">

                        Select the roles that should be assigned to this user.

                    </p>

                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    @forelse ($this->roles as $role)

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">

                        <input
                            type="checkbox"
                            wire:model="selectedRoles"
                            value="{{ $role->id }}"
                            class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                        <div>

                            <p class="font-medium text-slate-800">

                                {{ $role->name }}

                            </p>

                            <p class="mt-1 text-xs text-slate-500">

                                ID: {{ $role->id }}

                            </p>

                        </div>

                    </label>

                    @empty

                    <div class="col-span-full rounded-xl border border-dashed border-slate-300 px-6 py-10 text-center">

                        <p class="text-slate-500">

                            No roles found.

                        </p>

                    </div>

                    @endforelse

                </div>

            </div>

            <div class="flex items-center justify-end gap-4 border-t border-slate-200 bg-slate-50 px-8 py-5">

                <a
                    href="{{ route('users.index') }}"
                    wire:navigate
                    class="rounded-xl border border-slate-300 px-6 py-3 text-slate-700 transition hover:bg-white">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-700">

                    Save Roles

                </button>

            </div>

        </div>

    </form>

</div>