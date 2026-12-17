<?php

use App\Domains\Employee\DTOs\Employee\EmployeeDTO;
use App\Domains\Employee\UseCases\Employee\UpdateEmployeeUseCase;
use App\Common\Traits\FlashMessageException;
use App\Domains\Department\UseCases\GetDepartmentWithPositionsUseCase\GetDepartmentWithPositionsUseCase;
use App\Domains\Employee\Repositories\Eloquent\Employee\EmployeeEloquentRepository;
use App\Domains\Employee\UseCases\ListAvailableManagersForUpdateUseCase\ListAvailableManagersForUpdateUseCase;
use App\Domains\Employee\UseCases\ListJobPositionsUseCase\ListJobPositionsUseCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Edit Employee')] class extends Component
{
    use FlashMessageException;

    protected UpdateEmployeeUseCase $updateEmployeeUseCase;
    protected EmployeeEloquentRepository $employeeEloquentRepository;

    public int $employee_id;

    public ?int $department_id = null;
    public ?int $job_position_id = null;
    public ?int $parent_id = null;

    public string $job_title = '';
    public bool $is_active = true;

    public string $employee_number = '';
    public string $employee_name = '';

    public array $departments = [];
    public array $managers = [];

    public function boot(
        UpdateEmployeeUseCase $updateEmployeeUseCase,
        EmployeeEloquentRepository $employeeEloquentRepository,
    ): void {
        $this->updateEmployeeUseCase = $updateEmployeeUseCase;
        $this->employeeEloquentRepository = $employeeEloquentRepository;
    }

    public function mount(
        string $id,
        GetDepartmentWithPositionsUseCase $departmentUseCase,
        ListAvailableManagersForUpdateUseCase $listAvailableManagersUseCase,
    ): void {
        $this->employee_id = (int) $id;

        $employee = $this->employeeEloquentRepository->find(
            $this->employee_id
        );

        $this->employee_number = $employee->employee_number;
        $this->employee_name = $employee->name;

        $this->department_id = $employee->department_id;
        $this->job_position_id = $employee->job_position_id;
        $this->parent_id = $employee->parent_id;

        $this->departments = $departmentUseCase->execute();
        $this->managers = $listAvailableManagersUseCase->execute($this->employee_id);

        $this->job_title = $employee->job_title;
        $this->is_active = $employee->is_active;
    }

    protected function rules(): array
    {
        return [
            'department_id' => [
                'nullable',
                'integer',
                Rule::exists('departments', 'id'),
            ],

            'job_position_id' => [
                'nullable',
                'integer',
                Rule::exists('job_positions', 'id'),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('employees', 'id'),
            ],

            'job_title' => [
                'required',
                'string',
                'max:255',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function update()
    {
        $validation = $this->flashValidationMessage(
            [
                'department_id' => $this->department_id,
                'job_position_id' => $this->job_position_id,
                'parent_id' => $this->parent_id,
                'job_title' => $this->job_title,
                'is_active' => $this->is_active,
            ],
            $this->rules()
        );

        if (!$validation) {
            return;
        }

        try {
            $employeeEntity = $this->employeeEloquentRepository->find(
                $this->employee_id
            );

            $dto = EmployeeDTO::fromArray([
                'name' => $employeeEntity->name,
                'email' => '',
                'password' => '',

                'department_id' => $validation['department_id'],
                'job_position_id' => $validation['job_position_id'],
                'parent_id' => $validation['parent_id'],
                'job_title' => $validation['job_title'],
                'is_active' => $validation['is_active'],
            ]);

            $this->updateEmployeeUseCase->execute(
                $dto,
                $employeeEntity
            );

            session()->flash(
                'success',
                'Employee information updated successfully.'
            );

            return $this->redirectRoute(
                'employees.show',
                ['id' => $this->employee_id]
            );
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }
};
?>


<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('employees.index') }}"
                    wire:navigate
                    class="hover:text-blue-600">
                    Employees
                </a>

                <span>/</span>

                <span>Edit Employee</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                Edit Employee
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage employee assignment, position and employment status.
            </p>
        </div>

        <a href="{{ route('employees.show', ['id' => $employee_id]) }}"
            wire:navigate
            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Cancel
        </a>
    </div>


    <form wire:submit="update" class="space-y-6">

        {{-- Employee Overview --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Employee Overview
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Basic employee identification.
                </p>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-600">
                        Employee Name
                    </label>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-medium text-slate-800">
                        {{ $employee_name }}
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-600">
                        Employee Number
                    </label>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-medium text-slate-800">
                        {{ $employee_number }}
                    </div>
                </div>

            </div>
        </section>


        {{-- Organizational Assignment --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Organizational Assignment
                        </h2>

                        <p class="text-sm text-slate-500">
                            Define the employee's department and reporting manager.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">

                {{-- Department --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Department
                    </label>

                    <select wire:model="department_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">Select Department</option>

                        @foreach($departments as $department)
                        <option value="{{ $department['id'] }}">
                            {{ $department['name'] }}
                        </option>
                        @endforeach

                    </select>

                    @error('department_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-slate-400">
                        Changing the department does not change the department of subordinates.
                    </p>
                </div>


                {{-- Direct Manager --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Direct Manager
                    </label>

                    <select wire:model="parent_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">No Direct Manager (Root)</option>

                        @foreach($managers as $id => $manager)
                        <option value="{{ $id }}">
                            {{ $manager }}
                        </option>
                        @endforeach

                    </select>

                    @error('parent_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-slate-400">
                        Changing the manager moves the employee and their existing subtree.
                    </p>
                </div>

            </div>
        </section>


        {{-- Employment Details --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M20 7h-9m9 0v9m0-9L10 17l-4-4-3 3" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Employment Details
                        </h2>

                        <p class="text-sm text-slate-500">
                            Update the employee's professional information.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">

                {{-- Job Position --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Job Position <span class="text-red-500">*</span>
                    </label>

                    <select wire:model="job_position_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">Select Job Position</option>

                        @foreach($departments as $department)
                        <optgroup label="{{ $department['name'] }}">

                            @foreach($department['job_positions'] as $position)
                            <option value="{{ $position['id'] }}">
                                {{ $position['name'] }}
                            </option>
                            @endforeach

                        </optgroup>
                        @endforeach

                    </select>

                    <p class="mt-1.5 text-xs text-slate-400">
                        Positions are grouped by their departments.
                    </p>

                    @error('job_position_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Job Title --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Job Title
                    </label>

                    <input type="text"
                        wire:model="job_title"
                        placeholder="e.g. Senior Cardiologist"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('job_title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>


        {{-- Employment Status --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-semibold text-slate-900">
                            Employment Status
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Control whether this employee is currently active.
                        </p>
                    </div>
                </div>

                <label class="inline-flex cursor-pointer items-center gap-3">

                    <span class="text-sm font-medium text-slate-700">
                        {{ $is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <input type="checkbox"
                        wire:model="is_active"
                        class="peer sr-only">

                    <span class="relative h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus:ring-4 peer-focus:ring-emerald-100
                                 after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-5">
                    </span>

                </label>

            </div>

            @error('is_active')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </section>


        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">

            <a href="{{ route('employees.show', ['id' => $employee_id]) }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancel
            </a>

            <button type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">

                <span wire:loading.remove wire:target="update">
                    Save Changes
                </span>

                <span wire:loading wire:target="update">
                    Saving Changes...
                </span>

            </button>

        </div>

    </form>

</div>