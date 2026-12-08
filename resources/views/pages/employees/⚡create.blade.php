<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Department\UseCases\GetDepartmentWithPositionsUseCase\GetDepartmentWithPositionsUseCase;
use App\Domains\Employee\DTOs\Employee\EmployeeDTO;
use App\Domains\Employee\UseCases\Employee\CreateEmployeeUseCase;
use App\Domains\Employee\UseCases\ListAvailableManagersUseCase\ListAvailableManagersUseCase;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Validation\Rule;


new #[Layout('layouts.dashboard')] #[Title('Create Employee')] class extends Component
{
    use FlashMessageException;

    protected CreateEmployeeUseCase $createEmployeeUseCase;

    // Hospital account
    public string $name = '';
    public string $email = '';
    public string $password = '';

    // Employee profile
    public string $employee_number = '';
    public array $departments = [];
    public int|string|null $department_id = null;
    public int|string|null $job_position_id = null;

    // Manager assignment
    public array $managers = [];
    public int|string|null $parent_id = null;

    // Personal information
    public string $phone = '';
    public string $personal_email = '';
    public string $gender = '';
    public string $date_of_birth = '';
    public string $national_id = '';
    public string $address = '';
    public string $hire_date = '';
    public string $job_title = '';
    public bool $is_active = true;

    public function boot(
        CreateEmployeeUseCase $createEmployeeUseCase,
    ): void {
        $this->createEmployeeUseCase = $createEmployeeUseCase;
    }

    protected function rules(): array
    {
        return [
            // User Account
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            // Employee Identification
            'employee_number' => [
                'required',
                'string',
                'max:100',
                'unique:employees,employee_number',
            ],

            'national_id' => [
                'required',
                'string',
                'max:50',
                'unique:employees,national_id',
            ],

            // Department
            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')
                    ->where('is_active', true),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            // Personal Information
            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'personal_email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:employees,email',
            ],

            'gender' => [
                'required',
                'string',
                'max:20',
            ],

            'date_of_birth' => [
                'required',
                'date',
                'before:today',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            // Employment Information
            'hire_date' => [
                'required',
                'date',
                'after:date_of_birth',
            ],

            'job_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'job_position_id' => [
                'required',
                'integer',
                Rule::exists('job_positions', 'id')
                    ->where('department_id', $this->department_id),
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function mount(
        GetDepartmentWithPositionsUseCase $useCase,
        ListAvailableManagersUseCase $listAvailableManagersUseCase
    ): void {
        $this->departments = $useCase->execute();
        $this->managers = $listAvailableManagersUseCase->execute();
    }

    public function create()
    {
        $data = [
            'name'            => $this->name,
            'email'           => $this->email,
            'password'        => $this->password,
            'department_id'   => $this->department_id,
            'job_position_id' => $this->job_position_id,
            'parent_id'       => $this->parent_id,
            'employee_number' => $this->employee_number,
            'phone'           => $this->phone,
            'personal_email'  => $this->personal_email,
            'gender'          => $this->gender,
            'date_of_birth'   => $this->date_of_birth,
            'national_id'     => $this->national_id,
            'address'         => $this->address,
            'hire_date'       => $this->hire_date,
            'job_title'       => $this->job_title,
            'is_active'       => $this->is_active,
        ];


        $validation = $this->flashValidationMessage(
            $data,
            $this->rules()
        );

        if (!$validation) {
            return;
        }

        try {
            $dto = EmployeeDTO::fromArray($validation);

            $this->createEmployeeUseCase->execute($dto);

            session()->flash(
                'success',
                'Employee created successfully.'
            );

            return $this->redirectRoute('employees.index');
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }
};
?>

<div class="mx-auto max-w-5xl space-y-6">

    {{-- Page Header --}}
    <div class="space-y-5">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}"
                wire:navigate
                class="text-slate-400 transition hover:text-blue-600">
                Dashboard
            </a>

            <span class="text-slate-300">/</span>

            <a href="{{ route('employees.index') }}"
                wire:navigate
                class="text-slate-400 transition hover:text-blue-600">
                Employee Management
            </a>

            <span class="text-slate-300">/</span>

            <span class="font-semibold text-slate-700">
                New Employee
            </span>
        </nav>

        {{-- Heading --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center
                        rounded-2xl bg-blue-50 text-blue-600">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-7 w-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.7">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 4v16m8-8H4" />
                    </svg>

                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                            Employee Onboarding
                        </h1>

                        <span class="rounded-full bg-blue-50 px-3 py-1
                                 text-xs font-semibold text-blue-700">
                            HR
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Register a new team member and configure their hospital profile.
                    </p>
                </div>

            </div>

            <a href="{{ route('employees.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2
       rounded-xl border border-slate-200 bg-white
       px-4 py-2.5 text-sm font-semibold
       text-slate-600 shadow-sm transition
       hover:border-blue-200 hover:bg-blue-50
       hover:text-blue-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />
                </svg>

                Employee Directory
            </a>

        </div>
    </div>


    {{-- Information Notice --}}
    <div class="flex gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 p-4">

        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
            </svg>
        </div>

        <div>
            <p class="text-sm font-semibold text-blue-900">
                Employee Registration
            </p>
            <p class="mt-1 text-sm leading-5 text-blue-700">
                Complete the required information below. The hospital account credentials will be used by the employee to access the system.
            </p>
        </div>

    </div>


    <form wire:submit="create" class="space-y-6">

        {{-- Hospital Account --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 10-8 0 4 4 0 008 0zm2 10v-2a4 4 0 00-3-3.87" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Hospital Account
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Login credentials and account information
                    </p>
                </div>

                <span class="ml-auto hidden rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-500 sm:block">
                    Account Details
                </span>

            </div>


            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Full Name --}}
                <div class="sm:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        placeholder="Enter employee full name"
                        autocomplete="name"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('name')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Hospital Email --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Hospital Email <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        wire:model="email"
                        placeholder="employee@hospital.com"
                        autocomplete="email"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    <p class="mt-1.5 text-xs text-slate-400">
                        Used to log in to the hospital system.
                    </p>

                    @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Password --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Password <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        wire:model="password"
                        placeholder="Minimum 8 characters"
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    <p class="mt-1.5 text-xs text-slate-400">
                        Use at least 8 characters.
                    </p>

                    @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

        </section>


        {{-- Employee Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Employee Information
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Personal details and employment record
                    </p>
                </div>

                <span class="ml-auto hidden rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-500 sm:block">
                    Personal Details
                </span>

            </div>


            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Employee Number --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Employee Number <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        wire:model="employee_number"
                        placeholder="e.g. EMP-001"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('employee_number')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Phone --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Phone Number <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        wire:model="phone"
                        placeholder="e.g. 01012345678"
                        autocomplete="tel"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('phone')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Personal Email --}}
                <div class="sm:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Personal Email <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        wire:model="personal_email"
                        placeholder="e.g. employee@gmail.com"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    <p class="mt-1.5 text-xs text-slate-400">
                        Personal contact email, separate from the hospital login email.
                    </p>

                    @error('personal_email')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Gender --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Gender <span class="text-red-500">*</span>
                    </label>

                    <select
                        wire:model="gender"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        <option value="">Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>

                    </select>

                    @error('gender')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Date of Birth --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Date of Birth <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        wire:model="date_of_birth"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('date_of_birth')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- National ID --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        National ID <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        wire:model="national_id"
                        placeholder="Enter national ID"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('national_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Hire Date --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Hire Date <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        wire:model="hire_date"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    @error('hire_date')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


            </div>

        </section>


        {{-- Employment Assignment --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7M9 12h6m-6 4h6" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Employment Assignment
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Department, job position and employment title
                    </p>
                </div>

            </div>


            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Department --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Department <span class="text-red-500">*</span>
                    </label>

                    <select
                        wire:model="department_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        <option value="">Select Department</option>

                        @foreach ($departments as $department)
                        <option value="{{ $department['id'] }}">
                            {{ $department['name'] }}
                        </option>
                        @endforeach

                    </select>

                    @error('department_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Job Position --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Job Position <span class="text-red-500">*</span>
                    </label>

                    <select
                        wire:model="job_position_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        <option value="">Choose an employee position</option>

                        @foreach ($departments as $department)
                        @if (!empty($department['job_positions']))
                        <optgroup label="{{ $department['name'] }}">

                            @foreach ($department['job_positions'] as $position)
                            <option value="{{ $position['id'] }}">
                                {{ $position['name'] }}
                            </option>
                            @endforeach

                        </optgroup>
                        @endif
                        @endforeach

                    </select>

                    <p class="mt-1.5 text-xs text-slate-400">
                        Positions are grouped by their departments.
                    </p>

                    @error('job_position_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Direct Manager --}}
                <div class="sm:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Reports To
                        <span class="ml-1 text-xs font-normal text-slate-400">(Optional)</span>
                    </label>

                    <select
                        wire:model="parent_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        <option value="">No Direct Manager</option>

                        @foreach ($managers as $id => $manager)
                        <option value="{{ $id }}">
                            {{ $manager }}
                        </option>
                        @endforeach

                    </select>

                    <p class="mt-1.5 text-xs text-slate-400">
                        Select the employee's direct reporting manager.
                        Leave empty for root-level employees.
                    </p>

                    @error('parent_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

                {{-- Job Title --}}
                <div class="sm:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Job Title
                        <span class="ml-1 text-xs font-normal text-slate-400">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        wire:model="job_title"
                        placeholder="e.g. Senior Cardiologist"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                    <p class="mt-1.5 text-xs text-slate-400">
                        Additional professional title or specialization.
                    </p>

                    @error('job_title')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

        </section>


        {{-- Address --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z" />
                        <circle cx="12" cy="9" r="2.5" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Contact Address
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Employee residential address
                    </p>
                </div>

            </div>


            <div class="p-6 sm:p-8">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Address
                    <span class="ml-1 text-xs font-normal text-slate-400">(Optional)</span>
                </label>

                <textarea
                    wire:model="address"
                    rows="4"
                    placeholder="Enter full residential address..."
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>

                @error('address')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror

            </div>

        </section>


        {{-- Employment Status --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div>
                        <p class="font-semibold text-slate-800">
                            Employee Status
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Control whether this employee is active in the system.
                        </p>
                    </div>

                </div>


                <label class="inline-flex cursor-pointer items-center gap-3">

                    <span class="text-sm font-semibold {{ $is_active ? 'text-emerald-700' : 'text-slate-500' }}">
                        {{ $is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <input
                        type="checkbox"
                        wire:model="is_active"
                        class="peer sr-only">

                    <span class="relative h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus:ring-4 peer-focus:ring-emerald-100">
                        <span class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow-sm transition peer-checked:translate-x-5"></span>
                    </span>

                </label>

            </div>

        </section>


        {{-- Form Actions --}}
        <div class="flex items-center gap-4">

            <a href="{{ route('employees.index') }}"
                wire:navigate
                class="form-action-button form-action-cancel">
                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="form-action-button form-action-submit disabled:opacity-60">

                <span wire:loading.remove>Register Employee</span>
                <span wire:loading>Registering...</span>

            </button>

        </div>

    </form>

</div>