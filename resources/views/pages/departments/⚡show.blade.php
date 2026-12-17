<?php

use App\Domains\Department\Entities\Department\DepartmentEntity;
use App\Domains\Department\UseCases\ShowDepartmentUseCase\ShowDepartmentUseCase;
use App\Models\Department;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Department')] class extends Component
{
    protected ShowDepartmentUseCase $showDepartmentUseCase;

    public int $department_id;

    #[Url]
    public string $include = '';

    public function boot(
        ShowDepartmentUseCase $showDepartmentUseCase
    ): void {
        $this->showDepartmentUseCase = $showDepartmentUseCase;
    }

    public function mount(int $id): void
    {
        $this->department_id = $id;

        $department = Department::findOrFail($id);

        $this->authorize('view', $department);
    }


    public function loadRelation(): void
    {
        $department = Department::findOrFail($this->department_id);

        $this->authorize('view', $department);
        
        $include = trim($this->include);

        if ($include === '') {
            $this->redirectRoute(
                'departments.show',
                [
                    'id' => $this->department_id,
                ],
                navigate: true
            );

            return;
        }

        $this->redirectRoute(
            'departments.show',
            [
                'id' => $this->department_id,
                'include' => $include,
            ],
            navigate: true
        );
    }

    #[Computed]
    public function department(): DepartmentEntity
    {
        return $this->showDepartmentUseCase->execute(
            $this->department_id
        );
    }
};
?>

<div class="mx-auto max-w-7xl space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-3 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('departments.list') }}"
                    wire:navigate
                    class="transition hover:text-blue-600">
                    Departments
                </a>

                <span>/</span>

                <span class="font-medium text-slate-700">Details</span>
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Department Details
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                View department information and related records.
            </p>
        </div>

        <a href="{{ route('departments.list') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>

            Back to Departments
        </a>

    </div>


    {{-- Department Profile --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">

            <div class="flex items-center gap-5">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-2xl font-bold text-blue-600">
                    {{ strtoupper(substr($this->department->name, 0, 1)) }}
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Hospital Department
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $this->department->name }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Department ID: #{{ $this->department->id }}
                    </p>
                </div>

            </div>

            <div>
                @if ($this->department->is_active)
                <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Active Department
                </span>
                @else
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                    <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                    Inactive Department
                </span>
                @endif
            </div>

        </div>


        {{-- Quick Information --}}
        <div class="grid grid-cols-1 gap-4 border-t border-slate-100 bg-slate-50/70 p-6 sm:grid-cols-3 sm:p-8">

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department Code
                </p>

                <p class="mt-2 font-mono text-lg font-bold text-slate-800">
                    {{ $this->department->code }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Created At
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-800">
                    {{ $this->department->created_at->format('M d, Y') }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    {{ $this->department->created_at->format('h:i A') }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Last Updated
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-800">
                    {{ $this->department->updated_at->format('M d, Y') }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    {{ $this->department->updated_at->format('h:i A') }}
                </p>
            </div>

        </div>

    </div>


    {{-- Include Relation --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-5 flex items-start gap-4">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>

            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Related Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Load additional department relationships.
                </p>
            </div>

        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="flex-1">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Include Relation
                </label>

                <input
                    type="text"
                    wire:model="include"
                    wire:keydown.enter="loadRelation"
                    placeholder="e.g. creator"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

            </div>

            <button
                type="button"
                wire:click="loadRelation"
                wire:loading.attr="disabled"
                wire:target="loadRelation"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:opacity-50">

                <span wire:loading.remove wire:target="loadRelation">
                    Load Relation
                </span>

                <span wire:loading wire:target="loadRelation">
                    Loading...
                </span>

            </button>

        </div>

        <p class="mt-3 text-xs text-slate-400">
            Example: creator
        </p>

    </div>


    {{-- Basic Information --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-slate-100 pb-5">

            <h2 class="text-lg font-bold text-slate-900">
                General Information
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Basic details and description of this department.
            </p>

        </div>


        {{-- Information Grid --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department ID
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    #{{ $this->department->id }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department Code
                </p>

                <p class="mt-2 font-mono text-lg font-bold text-slate-800">
                    {{ $this->department->code }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Created By
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $this->department->created_by
                        ? '#' . $this->department->created_by
                        : 'System' }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Department Status
                </p>

                <p class="mt-2 text-lg font-bold {{ $this->department->is_active ? 'text-green-600' : 'text-slate-500' }}">
                    {{ $this->department->is_active ? 'Active' : 'Inactive' }}
                </p>
            </div>

        </div>


        {{-- Description --}}
        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50/70 p-5">

            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Description
            </p>

            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">
                {{ $this->department->description ?: 'No description provided.' }}
            </p>

        </div>

    </div>


    {{-- Creator Relation --}}
    @if ($this->department->creator)

    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="flex items-center gap-4 border-b border-blue-100 bg-blue-50/70 px-6 py-5 sm:px-8">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m14-10a4 4 0 100-8m6 18v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75" />
                </svg>

            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Creator Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    User who created this department.
                </p>
            </div>

        </div>


        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Name
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->department->creator->name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Email
                </p>

                <p class="mt-2 font-semibold text-slate-800">
                    {{ $this->department->creator->email->value() }}
                </p>
            </div>

        </div>

    </div>

    @endif


    {{-- Footer --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

        <a
            href="{{ route('departments.list') }}"
            wire:navigate
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

            Back to Departments

        </a>

    </div>

</div>