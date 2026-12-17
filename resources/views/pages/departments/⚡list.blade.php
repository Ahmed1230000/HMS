<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Department\UseCases\Department\DeleteDepartmentUseCase;
use App\Domains\Department\UseCases\ListDepartmentsUseCase\ListDepartmentsUseCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Department;

new #[Layout('layouts.dashboard')] #[Title('Departments')] class extends Component
{
    use FlashMessageException;

    protected ListDepartmentsUseCase $listDepartmentsUseCase;

    protected DeleteDepartmentUseCase $deleteDepartmentUseCase;

    public function boot(
        ListDepartmentsUseCase $listDepartmentsUseCase,
        DeleteDepartmentUseCase $deleteDepartmentUseCase
    ): void {
        $this->listDepartmentsUseCase = $listDepartmentsUseCase;
        $this->deleteDepartmentUseCase = $deleteDepartmentUseCase;
    }

    public function mount(): void
    {
        $this->authorize('viewAny', Department::class);
    }

    #[Computed]
    public function departments()
    {
        return $this->listDepartmentsUseCase->execute();
    }

    public function delete(int $id): void
    {
        try {

            $this->deleteDepartmentUseCase->execute($id);

            unset($this->departments);

            session()->flash(
                'success',
                'Department deleted successfully.'
            );
        } catch (\Throwable $exception) {

            $this->handleException($exception);
        }
    }
};
?>
<div class="mx-auto max-w-7xl space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-3 flex items-center gap-2 text-sm text-slate-500">
                <span>Management</span>
                <span>/</span>
                <span class="font-medium text-slate-700">Departments</span>
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Departments
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage hospital departments, their information and availability.
            </p>
        </div>

        @can('create', \App\Models\Department::class)
        <a
            href="{{ route('departments.create') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/20">

            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>

            Create Department
        </a>
        @endcan

    </div>


    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Departments
                    </p>

                    <h3 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $this->departments->total() }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                    </svg>

                </div>

            </div>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Current Page
                    </p>

                    <h3 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $this->departments->currentPage() }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                </div>

            </div>

        </div>

    </div>


    {{-- Departments Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    All Departments
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    A list of all registered hospital departments.
                </p>
            </div>

            <span class="text-sm font-medium text-slate-500">
                Showing {{ $this->departments->count() }}
                of {{ $this->departments->total() }} departments
            </span>

        </div>


        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Department
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Code
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Created At
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse ($this->departments as $department)

                    <tr wire:key="department-{{ $department->id }}"
                        class="transition hover:bg-slate-50/80">

                        {{-- Department --}}
                        <td class="whitespace-nowrap px-6 py-5">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-600">
                                    {{ strtoupper(substr($department->name, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $department->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        ID: #{{ $department->id }}
                                    </p>
                                </div>

                            </div>

                        </td>


                        {{-- Code --}}
                        <td class="whitespace-nowrap px-6 py-5">

                            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-xs font-semibold text-slate-600">
                                {{ $department->code }}
                            </span>

                        </td>


                        {{-- Status --}}
                        <td class="whitespace-nowrap px-6 py-5">

                            @if ($department->is_active)

                            <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">

                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>

                                Active

                            </span>

                            @else

                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">

                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>

                                Inactive

                            </span>

                            @endif

                        </td>


                        {{-- Created At --}}
                        <td class="whitespace-nowrap px-6 py-5">

                            <p class="text-sm font-medium text-slate-700">
                                {{ $department->created_at->format('M d, Y') }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $department->created_at->format('h:i A') }}
                            </p>

                        </td>


                        {{-- Actions --}}
                        <td class="whitespace-nowrap px-6 py-5">

                            <div class="flex items-center justify-end gap-2">

                                @can('view', $department)

                                <a
                                    href="{{ route('departments.show', $department->id) }}"
                                    wire:navigate
                                    title="View Department"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                                    </svg>

                                </a>

                                @endcan


                                @can('update', $department)

                                <a
                                    href="{{ route('departments.edit', $department->id) }}"
                                    wire:navigate
                                    title="Edit Department"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>

                                </a>

                                @endcan


                                @can('delete', $department)

                                <button
                                    type="button"
                                    wire:click="delete({{ $department->id }})"
                                    wire:confirm="Are you sure you want to delete this department?"
                                    wire:loading.attr="disabled"
                                    wire:target="delete({{ $department->id }})"
                                    title="Delete Department"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 bg-white text-red-500 transition hover:bg-red-50 hover:text-red-700 disabled:opacity-50">

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-12 0h18" />
                                    </svg>

                                </button>

                                @endcan

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">

                                <svg class="h-8 w-8" fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                </svg>

                            </div>

                            <h3 class="mt-4 text-base font-bold text-slate-800">
                                No departments found
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                There are currently no departments registered.
                            </p>

                            @can('create', \App\Models\Department::class)

                            <a
                                href="{{ route('departments.create') }}"
                                wire:navigate
                                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                                Create your first department

                            </a>

                            @endcan

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination Footer --}}
        @if ($this->departments->hasPages())

        <div class="border-t border-slate-100 bg-white px-6 py-5">

            {{ $this->departments->links() }}

        </div>

        @endif

    </div>

</div>