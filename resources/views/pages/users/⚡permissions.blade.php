<?php

use App\Domains\Authorization\DTOs\Permission\SyncUserPermissionsDTO;
use App\Domains\Authorization\UseCases\ListPermissionsUseCase\ListPermissionsUseCase;
use App\Domains\Authorization\UseCases\SyncUserPermissionsUseCase\SyncUserPermissionsUseCase;
use App\Domains\User\UseCases\getDirectPermissionsUseCase\getDirectPermissionsUseCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Permissions')] class extends Component
{
    /*
    |--------------------------------------------------------------------------
    | Properties
    |--------------------------------------------------------------------------
    */
    #[Locked]
    public int $user_id;

    public int $perPage = 10;

    public array $selectedPermissions = [];

    protected ListPermissionsUseCase $listPermissionsUseCase;

    protected SyncUserPermissionsUseCase $syncUserPermissionsUseCase;

    protected getDirectPermissionsUseCase $getDirectPermissionsUseCase;

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    public function boot(
        ListPermissionsUseCase $listPermissionsUseCase,
        SyncUserPermissionsUseCase $syncUserPermissionsUseCase,
        getDirectPermissionsUseCase $getDirectPermissionsUseCase
    ): void {
        $this->listPermissionsUseCase = $listPermissionsUseCase;

        $this->syncUserPermissionsUseCase = $syncUserPermissionsUseCase;

        $this->getDirectPermissionsUseCase = $getDirectPermissionsUseCase;
    }

    /*
    |--------------------------------------------------------------------------
    | Mount
    |--------------------------------------------------------------------------
    */

    public function mount(int $id): void
    {
        $user = \App\Models\User::findOrFail($id);

        $this->user_id = $id;

        $this->authorize('managePermissions', $user);

        $this->selectedPermissions = $this->getDirectPermissionsUseCase
            ->execute($id);
    }

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    */

    #[Computed]
    public function permissions()
    {
        return $this->listPermissionsUseCase->execute($this->perPage);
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

            'selectedPermissions' => [
                'array',
            ],

            'selectedPermissions.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        $dto = SyncUserPermissionsDTO::fromArray([
            'user_id' => $data['user_id'],
            'permissions' => $data['selectedPermissions'],
        ]);

        $this->syncUserPermissionsUseCase->execute($dto);

        session()->flash(
            'success',
            'User permissions updated successfully.'
        );

        $this->redirectRoute('users.index');
    }
};
?>



<div class="mx-auto max-w-6xl space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('users.index') }}"
                    wire:navigate
                    class="transition hover:text-blue-600">
                    Users
                </a>

                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>

                <span class="font-medium text-slate-700">
                    Assign Permissions
                </span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Manage User Permissions
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Control what this user can access and perform within HMS.
            </p>
        </div>

        <a href="{{ route('users.index') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">

            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>

            Back to Users
        </a>

    </div>


    {{-- User Information --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Managing permissions for
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-slate-900">
                        User #{{ $user_id }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        User access management
                    </p>
                </div>

            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                Permission Management
            </div>

        </div>

        <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-4">
            <p class="text-sm text-slate-500">
                <span class="font-semibold text-slate-700">
                    Important:
                </span>
                Changes will be applied to this user's direct permissions.
            </p>
        </div>

    </div>


    {{-- Permissions Form --}}
    <form wire:submit="assign"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Section Header --}}
        <div class="flex flex-col gap-4 border-b border-slate-200 p-6 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-start gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 12.75 11.25 15 15 9.75M12 3l2.1 1.3 2.45-.1 1.1 2.2 2.1 1.25-.45 2.4 1 2.25-1.6 1.85-.45 2.4-2.4.55-1.6 1.85-2.25-1-2.25 1-1.6-1.85-2.4-.55-.45-2.4-1.6-1.85 1-2.25-.45-2.4 2.1-1.25 1.1-2.2 2.45.1L12 3Z" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Available Permissions
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Select the permissions you want to grant to this user.
                    </p>
                </div>

            </div>

            <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                <svg class="h-4 w-4 text-slate-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l4.414 4.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                </svg>

                {{ $this->permissions->total() }} Permissions
            </div>

        </div>


        {{-- Permissions Grid --}}
        <div class="p-6">

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-2">

                @forelse ($this->permissions as $permission)

                <label wire:key="permission-{{ $permission->id }}"
                    class="group flex cursor-pointer items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 transition duration-200 hover:border-blue-300 hover:bg-blue-50/40 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/60">

                    <input
                        type="checkbox"
                        wire:model="selectedPermissions"
                        value="{{ $permission->id }}"
                        class="h-5 w-5 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-semibold text-slate-800 transition group-hover:text-blue-700">
                            {{ $permission->name }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Permission ID: {{ $permission->id }}
                        </p>

                    </div>

                    <svg class="h-5 w-5 shrink-0 text-slate-300 transition group-has-[:checked]:text-blue-600"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12.75 11.25 15 15 9.75" />
                    </svg>

                </label>

                @empty

                <div class="col-span-full rounded-xl border border-dashed border-slate-300 px-6 py-14 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <svg class="h-7 w-7" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.7"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l4.414 4.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                        </svg>
                    </div>

                    <h4 class="mt-4 font-semibold text-slate-800">
                        No Permissions Found
                    </h4>

                    <p class="mt-1 text-sm text-slate-500">
                        There are currently no permissions available.
                    </p>

                </div>

                @endforelse

            </div>


            {{-- Pagination --}}
            @if ($this->permissions->hasPages())

            <div class="mt-7 flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-slate-500">
                    Showing
                    <span class="font-semibold text-slate-800">
                        {{ $this->permissions->firstItem() }}
                    </span>
                    to
                    <span class="font-semibold text-slate-800">
                        {{ $this->permissions->lastItem() }}
                    </span>
                    of
                    <span class="font-semibold text-slate-800">
                        {{ $this->permissions->total() }}
                    </span>
                    results
                </p>

                <div class="pagination-container">
                    {{ $this->permissions->onEachSide(1)->links('pagination::tailwind') }}
                </div>

            </div>

            @endif

        </div>


        {{-- Form Footer --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

            <a href="{{ route('users.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">

                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="assign"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60">

                <svg wire:loading.remove wire:target="assign"
                    class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>

                <svg wire:loading wire:target="assign"
                    class="h-4 w-4 animate-spin" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
                </svg>

                <span wire:loading.remove wire:target="assign">
                    Save Changes
                </span>

                <span wire:loading wire:target="assign">
                    Saving Changes...
                </span>

            </button>

        </div>

    </form>

</div>