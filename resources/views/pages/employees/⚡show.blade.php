<?php

use App\Domains\Employee\UseCases\ShowEmplyeesUseCase\ShowEmplyeesUseCase;
use App\Models\Employee;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Employee Profile')] class extends Component
{
    protected ShowEmplyeesUseCase $showEmplyeesUseCase;

    public int $employee_id;

    public function boot(
        ShowEmplyeesUseCase $showEmplyeesUseCase
    ): void {
        $this->showEmplyeesUseCase = $showEmplyeesUseCase;
    }

    public function mount(string $id): void
    {
        $this->authorize('view', Employee::class);

        $this->employee_id = (int) $id;
    }

    #[Computed]
    public function employee()
    {
        return $this->showEmplyeesUseCase->execute(
            $this->employee_id
        );
    }
};
?>

<div class="mx-auto max-w-7xl space-y-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('employees.index') }}"
            wire:navigate
            class="transition hover:text-blue-600">
            Employees
        </a>

        <span>/</span>

        <span class="font-medium text-slate-800">
            Employee Profile
        </span>
    </div>

    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Employee Profile
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                View and manage employee information.
            </p>
        </div>

        <a href="{{ route('employees.index') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">

            <span>&larr;</span>
            Back to Employees
        </a>

    </div>

    {{-- Employee Profile Header --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="h-2 bg-blue-600"></div>

        <div class="flex flex-col justify-between gap-6 p-6 sm:flex-row sm:items-center sm:p-8">

            <div class="flex items-center gap-5">

                {{-- Avatar --}}
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-3xl font-bold uppercase text-blue-700 ring-1 ring-blue-100">
                    {{ substr($this->employee->name ?? 'E', 0, 1) }}
                </div>

                <div class="min-w-0">

                    <div class="flex flex-wrap items-center gap-3">

                        <h2 class="text-2xl font-bold text-slate-800">
                            {{ $this->employee->name }}
                        </h2>

                        @if ($this->employee->is_active)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Active
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                            Inactive
                        </span>
                        @endif

                    </div>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        {{ $this->employee->job_title ?: 'No job title specified' }}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500">

                        <span>
                            Employee #{{ $this->employee->employee_number }}
                        </span>

                        <span class="hidden h-1 w-1 rounded-full bg-slate-300 sm:block"></span>

                        <span>
                            {{ $this->employee->department_name ?? 'No department assigned' }}
                        </span>

                    </div>

                </div>

            </div>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('employees.update', ['id' => $this->employee->id]) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                    Update Employee
                </a>

            </div>

        </div>

    </section>

    {{-- Employment Overview --}}
    <section class="space-y-4">

        <div>
            <h3 class="text-lg font-bold text-slate-800">
                Employment Overview
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Employee identification and organizational assignment.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Employee ID --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Employee ID
                </p>

                <p class="mt-3 text-xl font-bold text-slate-800">
                    #{{ $this->employee->id }}
                </p>
            </div>

            {{-- Employee Number --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Employee Number
                </p>

                <p class="mt-3 text-xl font-bold text-slate-800">
                    {{ $this->employee->employee_number ?: '—' }}
                </p>
            </div>

            {{-- Department --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department
                </p>

                <p class="mt-3 text-lg font-bold text-slate-800">
                    {{ $this->employee->department_name ?? 'Not assigned' }}
                </p>
            </div>

            {{-- Job Position --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Job Position
                </p>

                <p class="mt-3 text-lg font-bold text-slate-800">
                    {{ $this->employee->job_position_name ?? 'Not assigned' }}
                </p>
            </div>

        </div>

    </section>

    {{-- Personal Information --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h3 class="font-bold text-slate-800">
                Personal Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Personal and contact details of the employee.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-7 p-6 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Full Name --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Full Name
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->name }}
                </p>
            </div>

            {{-- Personal Email --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Personal Email
                </p>

                <p class="mt-2 break-all font-medium text-slate-700">
                    {{ $this->employee->email ?: '—' }}
                </p>
            </div>

            {{-- Phone --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Phone Number
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->phone ?: '—' }}
                </p>
            </div>

            {{-- Gender --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Gender
                </p>

                <p class="mt-2 font-medium capitalize text-slate-700">
                    {{ $this->employee->gender ?: '—' }}
                </p>
            </div>

            {{-- Date Of Birth --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Date of Birth
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->date_of_birth?->format('Y-m-d') ?? '—' }}
                </p>
            </div>

            {{-- National ID --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    National ID
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->national_id ?: '—' }}
                </p>
            </div>

            {{-- Address --}}
            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Residential Address
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->address ?: 'No address provided.' }}
                </p>
            </div>

        </div>

    </section>

    {{-- Employment Information --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h3 class="font-bold text-slate-800">
                Employment Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Job assignment and employment details.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-7 p-6 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Job Title --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Job Title
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->job_title ?: '—' }}
                </p>
            </div>

            {{-- Job Position --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Job Position
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->job_position_name ?? 'Not assigned' }}
                </p>
            </div>

            {{-- Department --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->department_name ?? 'Not assigned' }}
                </p>
            </div>

            {{-- Hire Date --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Hire Date
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->hire_date?->format('Y-m-d') ?? '—' }}
                </p>
            </div>

            {{-- Employment Status --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Employment Status
                </p>

                <p class="mt-2 font-semibold {{ $this->employee->is_active ? 'text-emerald-700' : 'text-red-700' }}">
                    {{ $this->employee->is_active ? 'Active Employee' : 'Inactive Employee' }}
                </p>
            </div>

        </div>

    </section>

    {{-- Account Information --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h3 class="font-bold text-slate-800">
                Account Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                System account associated with this employee.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-7 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    User ID
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->user_id ? '#' . $this->employee->user_id : '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Account Name
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->user_name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Account Email
                </p>

                <p class="mt-2 break-all font-medium text-slate-700">
                    {{ $this->employee->user_email ?? '—' }}
                </p>
            </div>

        </div>

    </section>

    {{-- Audit Information --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h3 class="font-bold text-slate-800">
                Record Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Record creation and modification history.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-7 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Created By
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->employee->creator_name ?? 'System' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Created At
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->created_at?->format('Y-m-d H:i') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Last Updated
                </p>

                <p class="mt-2 font-medium text-slate-700">
                    {{ $this->employee->updated_at?->format('Y-m-d H:i') ?? '—' }}
                </p>
            </div>

        </div>

    </section>

    {{-- Footer Actions --}}
    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-6 sm:flex-row">

        <a href="{{ route('employees.index') }}"
            wire:navigate
            class="inline-flex h-12 items-center justify-center rounded-xl border border-slate-300 bg-white px-7 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

            Back to Employees
        </a>

        <a href="{{ route('employees.update', ['id' => $this->employee->id]) }}"
            wire:navigate
            class="inline-flex h-12 items-center justify-center rounded-xl bg-blue-600 px-7 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

            Update Employee
        </a>

    </div>

</div>