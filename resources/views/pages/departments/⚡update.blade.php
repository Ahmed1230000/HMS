<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Department\DTOs\Department\DepartmentDTO;
use App\Domains\Department\Entities\Department\DepartmentEntity;
use App\Domains\Department\UseCases\Department\UpdateDepartmentUseCase;
use App\Domains\Department\UseCases\ShowDepartmentUseCase\ShowDepartmentUseCase;
use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Department')] class extends Component
{
    use FlashMessageException;

    protected UpdateDepartmentUseCase $updateDepartmentUseCase;

    protected ShowDepartmentUseCase $showDepartmentUseCase;

    public int $department_id;

    public string $name = '';

    public string $code = '';

    public string $description = '';

    public bool $is_active = true;

    public function boot(
        UpdateDepartmentUseCase $updateDepartmentUseCase,
        ShowDepartmentUseCase $showDepartmentUseCase
    ): void {
        $this->updateDepartmentUseCase = $updateDepartmentUseCase;
        $this->showDepartmentUseCase = $showDepartmentUseCase;
    }

    public function mount(int $id): void
    {

        $this->department_id = $id;

        $department = Department::findOrFail($id);

        $this->authorize('update', $department);

        $department = $this->showDepartmentUseCase->execute($id);

        $this->name = $department->name;
        $this->code = $department->code;
        $this->description = $department->description ?? '';
        $this->is_active = $department->is_active;
    }

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'boolean',
            ],
        ];
    }

    public function update()
    {
        $department = Department::findOrFail($this->department_id);

        $this->authorize('update', $department);

        $data = [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];

        $validation = $this->flashValidationMessage(
            $data,
            $this->rules()
        );

        if (!$validation) {
            return;
        }

        try {

            $departmentEntity = $this->showDepartmentUseCase->execute(
                $this->department_id
            );

            $dto = DepartmentDTO::fromArray($validation);

            $this->updateDepartmentUseCase->execute(
                $dto,
                $departmentEntity
            );

            session()->flash(
                'success',
                'Department updated successfully.'
            );

            return $this->redirectRoute(
                'departments.show',
                $this->department_id
            );
        } catch (\Throwable $exception) {

            $this->handleException($exception);
        }
    }
};
?>

<div class="mx-auto max-w-5xl space-y-8">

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

                <a href="{{ route('departments.show', $department_id) }}"
                    wire:navigate
                    class="transition hover:text-blue-600">
                    Details
                </a>

                <span>/</span>

                <span class="font-medium text-slate-700">
                    Edit
                </span>

            </div>

            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Edit Department
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Update department information and configuration.
            </p>

        </div>

        <a href="{{ route('departments.show', $department_id) }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>

            Back to Details

        </a>

    </div>


    {{-- Current Department Information --}}
    <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-6">

        <div class="flex items-center gap-4">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">

                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                </svg>

            </div>

            <div class="flex-1">

                <p class="text-xs font-semibold uppercase tracking-wider text-blue-500">
                    Editing Department
                </p>

                <h2 class="mt-1 text-lg font-bold text-slate-900">
                    {{ $name ?: 'Department #' . $department_id }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Department ID: #{{ $department_id }}
                </p>

            </div>

            <span class="hidden rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-blue-600 sm:inline-flex">
                Edit Mode
            </span>

        </div>

    </div>


    {{-- Edit Form --}}
    <form wire:submit="update" class="space-y-6">

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Card Header --}}
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-6 sm:px-8">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>

                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Department Information
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Modify the information below.
                    </p>
                </div>

            </div>


            {{-- Form Fields --}}
            <div class="space-y-7 p-6 sm:p-8">

                {{-- Name & Code --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Name --}}
                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Department Name
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            wire:model="name"
                            placeholder="e.g. Cardiology"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        @error('name')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>


                    {{-- Code --}}
                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Department Code
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            wire:model="code"
                            placeholder="e.g. CARD"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm uppercase text-slate-800 outline-none transition placeholder:normal-case placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        @error('code')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>


                {{-- Description --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Description
                        <span class="font-normal text-slate-400">(Optional)</span>
                    </label>

                    <textarea
                        wire:model="description"
                        rows="5"
                        placeholder="Describe the department's responsibilities and services..."
                        class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"></textarea>

                    @error('description')
                    <p class="mt-2 text-xs font-medium text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Status --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <div class="flex items-center gap-2">

                                <h3 class="text-sm font-semibold text-slate-800">
                                    Department Status
                                </h3>

                                @if ($is_active)
                                <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                                @else
                                <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    Inactive
                                </span>
                                @endif

                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                Control whether this department is available in the system.
                            </p>

                        </div>

                        <label class="relative inline-flex cursor-pointer items-center">

                            <input
                                type="checkbox"
                                wire:model="is_active"
                                class="peer sr-only">

                            <div class="h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus:ring-4 peer-focus:ring-blue-500/20 after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:after:translate-x-5">
                            </div>

                        </label>

                    </div>

                </div>

            </div>


            {{-- Footer --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-end sm:px-8">

                <a
                    href="{{ route('departments.show', $department_id) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">

                    Cancel

                </a>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="update"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:opacity-60">

                    <span wire:loading.remove wire:target="update">
                        Save Changes
                    </span>

                    <span wire:loading wire:target="update">
                        Updating...
                    </span>

                    <svg wire:loading.remove wire:target="update"
                        class="h-4 w-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>

                </button>

            </div>

        </div>

    </form>

</div>