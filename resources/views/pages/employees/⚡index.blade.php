<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Employee\UseCases\Employee\DeleteEmployeeUseCase;
use App\Domains\Employee\UseCases\ListEmplyeesUseCase\ListEmplyeesUseCase;
use App\Models\Employee;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Employees')] class extends Component
{
    use FlashMessageException;

    protected ListEmplyeesUseCase $listEmplyeesUseCase;
    protected DeleteEmployeeUseCase $deleteEmployeeUseCase;

    public function boot(
        ListEmplyeesUseCase $listEmplyeesUseCase,
        DeleteEmployeeUseCase $deleteEmployeeUseCase
    ): void {
        $this->listEmplyeesUseCase = $listEmplyeesUseCase;
        $this->deleteEmployeeUseCase = $deleteEmployeeUseCase;
    }

    #[Computed]
    public function employees()
    {
        $this->authorize('viewAny', Employee::class);

        return $this->listEmplyeesUseCase->execute();
    }

    #[Computed]
    public function employeeStats(): array
    {
        $employees = $this->employees;

        return [
            'total' => $employees->total(),
            'active' => $employees->getCollection()->where('is_active', true)->count(),
            'inactive' => $employees->getCollection()->where('is_active', false)->count(),
        ];
    }

    public function delete(int $id): void
    {
        // Check delete permission through EmployeePolicy.
        $this->authorize('delete', Employee::class);

        try {
            $this->deleteEmployeeUseCase->execute($id);

            unset($this->employees);
            unset($this->employeeStats);

            session()->flash(
                'success',
                'Employee deleted successfully.'
            );
        } catch (\Exception $exception) {
            $this->handleException($exception);
        }
    }
};
?>

<div class="space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <span>Hospital Management</span>
                <span>/</span>
                <span class="font-medium text-blue-600">Employees</span>
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Employees
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage and monitor your hospital workforce.
            </p>
        </div>

        @can('create', \App\Models\Employee::class)
        <a
            href="{{ route('employees.create') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4v16m8-8H4" />
            </svg>

            Create Employee
        </a>
        @endcan

    </div>


    {{-- Flash Message --}}
    @if (session()->has('success'))
    <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5 13l4 4L19 7" />
        </svg>

        {{ session('success') }}
    </div>
    @endif


    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Employees --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Employees
                    </p>

                    <h3 class="mt-3 text-3xl font-bold text-slate-900">
                        {{ $this->employeeStats['total'] }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        Registered employees
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 20h5v-2a3 3 0 00-5.6-1.5M17 20H7m10 0v-2c0-.7-.15-1.36-.42-1.94M7 20H2v-2a3 3 0 015.6-1.5M7 20v-2c0-.7.15-1.36.42-1.94m0 0a5 5 0 019.16 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>


        {{-- Active Employees --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Active Employees
                    </p>

                    <h3 class="mt-3 text-3xl font-bold text-slate-900">
                        {{ $this->employeeStats['active'] }}
                    </h3>

                    <p class="mt-2 text-xs text-green-600">
                        Currently active
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>


        {{-- Inactive Employees --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Inactive Employees
                    </p>

                    <h3 class="mt-3 text-3xl font-bold text-slate-900">
                        {{ $this->employeeStats['inactive'] }}
                    </h3>

                    <p class="mt-2 text-xs text-red-500">
                        Currently inactive
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- Employees Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    All Employees
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    View and manage hospital employee records.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                <span class="font-semibold text-slate-800">
                    {{ $this->employeeStats['total'] }}
                </span>
                employees found
            </div>

        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-200">

                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Employee
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Employee Number
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Job Title
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Phone
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse ($this->employees as $employee)

                    <tr wire:key="employee-{{ $employee->id }}"
                        class="transition hover:bg-slate-50/80">

                        {{-- Employee --}}
                        <td class="whitespace-nowrap px-6 py-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold uppercase text-blue-700">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>

                                <div>
                                    <a
                                        href="{{ route('employees.show', $employee->id) }}"
                                        wire:navigate
                                        class="font-semibold text-slate-800 transition hover:text-blue-600">

                                        {{ $employee->name }}

                                    </a>

                                    <p class="mt-1 text-xs text-slate-400">
                                        ID: {{ $employee->id }}
                                    </p>
                                </div>

                            </div>

                        </td>


                        {{-- Employee Number --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                {{ $employee->employee_number }}
                            </span>
                        </td>


                        {{-- Job Title --}}
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                            {{ $employee->job_title ?: '—' }}
                        </td>


                        {{-- Phone --}}
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                            {{ $employee->phone ?: '—' }}
                        </td>


                        {{-- Status --}}
                        <td class="whitespace-nowrap px-6 py-4">

                            @if ($employee->is_active)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                Active
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                Inactive
                            </span>
                            @endif

                        </td>


                        {{-- Actions --}}
                        <td class="whitespace-nowrap px-6 py-4">

                            <div class="flex items-center justify-end gap-2">
                                @can('view', \App\Models\Employee::find($employee->id))
                                <a
                                    href="{{ route('employees.show', $employee->id) }}"
                                    wire:navigate
                                    title="View Employee"
                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" />
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                    </svg>

                                </a>
                                @endcan

                                @can('update', \App\Models\Employee::find($employee->id))
                                <a
                                    href="{{ route('employees.update', $employee->id) }}"
                                    wire:navigate
                                    title="Update Employee"
                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M16.862 4.487l2.651 2.651M7 17l4.5-.9L19.5 8.1a2.121 2.121 0 00-3-3L8.5 13.1 7 17zM5 21h14" />
                                    </svg>

                                </a>
                                @endcan

                                @can('delete', \App\Models\Employee::find($employee->id))
                                <button
                                    type="button"
                                    wire:click="delete({{ $employee->id }})"
                                    wire:confirm="Are you sure you want to delete {{ $employee->name }}?"
                                    wire:loading.attr="disabled"
                                    wire:target="delete({{ $employee->id }})"
                                    title="Delete Employee"
                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-50">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                    </svg>

                                </button>
                                @endcan

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M17 20h5v-2a3 3 0 00-5.6-1.5M17 20H7m10 0v-2c0-.7-.15-1.36-.42-1.94M7 20H2v-2a3 3 0 015.6-1.5M7 20v-2c0-.7.15-1.36.42-1.94m0 0a5 5 0 019.16 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>

                            <h3 class="mt-4 text-sm font-semibold text-slate-800">
                                No employees found
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Get started by adding your first hospital employee.
                            </p>

                            <a
                                href="{{ route('employees.create') }}"
                                wire:navigate
                                class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                                <span>+</span>
                                Create Employee

                            </a>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if ($this->employees->hasPages())
        <div class="border-t border-slate-200 bg-white px-6 py-4">
            {{ $this->employees->links() }}
        </div>
        @endif

    </div>

</div>