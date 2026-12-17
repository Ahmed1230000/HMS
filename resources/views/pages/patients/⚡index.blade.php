<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Patient\UseCases\ListPatientsUseCase\ListPatientsUseCase;
use App\Domains\Patient\UseCases\Patient\DeletePatientUseCase;
use App\Models\Patient;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Patients')] class extends Component
{
    use FlashMessageException;

    protected ListPatientsUseCase $listPatientsUseCase;
    protected DeletePatientUseCase $deletePatientUseCase;

    public function boot(
        ListPatientsUseCase $listPatientsUseCase,
        DeletePatientUseCase $deletePatientUseCase
    ): void {
        $this->listPatientsUseCase = $listPatientsUseCase;
        $this->deletePatientUseCase = $deletePatientUseCase;
    }

    public function mount()
    {
        $this->authorize('viewAny', Patient::class);
    }

    #[Computed]
    public function patients()
    {
        return $this->listPatientsUseCase->execute();
    }

    public function delete(int $id)
    {
        $patient = Patient::find($id);

        $this->authorize('delete', $patient->id);

        try {
            $this->deletePatientUseCase->execute($id);
            unset($this->patients);

            session()->flash(
                'success',
                'Patient deleted successfully.'
            );
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
};
?>
<div class="min-h-screen bg-slate-50/70 pb-10">
    <div class="mx-auto max-w-7xl space-y-7">

        {{-- Page Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <span>Dashboard</span>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Patients</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm8-3v6m3-3h-6" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                            Patients
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage and monitor hospital patients.
                        </p>
                    </div>
                </div>
            </div>

            @can('create', App\Models\Patient::class)
            <a href="{{ route('patients.create') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 5v14m-7-7h14" />
                </svg>

                Create Patient
            </a>
            @endcan

        </div>

        {{-- Success Message --}}
        @if (session()->has('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        {{-- Error Message --}}
        @error('error')
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v4m0 4h.01" />
            </svg>
            <span>{{ $message }}</span>
        </div>
        @enderror

        {{-- Patients Table --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <div>
                    <h2 class="font-bold text-slate-800">
                        All Patients
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View patient information and manage patient records.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                    Patient Records
                </div>
            </div>

            {{-- Responsive Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-[1050px] w-full text-left">

                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Patient ID
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Patient Number
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Patient Name
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Phone
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Gender
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($this->patients as $patient)

                        <tr wire:key="patient-{{ $patient->id }}"
                            class="transition hover:bg-slate-50/70">

                            {{-- Patient ID --}}
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800">
                                    #{{ $patient->id }}
                                </span>
                            </td>

                            {{-- Patient Number --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    {{ $patient->patient_number }}
                                </span>
                            </td>

                            {{-- Patient Name --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-sm font-bold text-violet-700">
                                        {{ strtoupper(substr($patient->name, 0, 1)) }}
                                    </div>

                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ $patient->name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Phone --}}
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600">
                                    {{ $patient->phone ?: '—' }}
                                </span>
                            </td>

                            {{-- Gender --}}
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-slate-600">
                                    {{ ucfirst($patient->gender) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @if ($patient->is_active)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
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
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @can('view', $patient)
                                    <a href="{{ route('patients.show', $patient->id) }}"
                                        wire:navigate
                                        title="View patient"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                        </svg>
                                    </a>
                                    @endcan

                                    @can('update', $patient)
                                    <a href="{{ route('patients.update', $patient->id) }}"
                                        wire:navigate
                                        title="Update patient"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4 11.5-11.5z" />
                                        </svg>
                                    </a>
                                    @endcan

                                    @can('delete', $patient)
                                    <button
                                        type="button"
                                        wire:click="delete({{ $patient->id }})"
                                        wire:confirm="Are you sure you want to delete this patient? {{ $patient->name }}"
                                        wire:loading.attr="disabled"
                                        wire:target="delete({{ $patient->id }})"
                                        title="Delete patient"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 disabled:opacity-50">

                                        <svg wire:loading.remove
                                            wire:target="delete({{ $patient->id }})"
                                            class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 6h18m-2 0-1 14H6L5 6m3 0V4a1 1 0 011-1h6a1 1 0 011 1v2m-5 4v6m4-6v6" />
                                        </svg>

                                        <svg wire:loading
                                            wire:target="delete({{ $patient->id }})"
                                            class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4" />
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                                        </svg>
                                    </button>
                                    @endcan

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8z" />
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-slate-700">
                                    No patients found
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    There are no patient records to display yet.
                                </p>

                                @can('create', App\Models\Patient::class)
                                <a href="{{ route('patients.create') }}"
                                    wire:navigate
                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 5v14m-7-7h14" />
                                    </svg>

                                    Create First Patient
                                </a>
                                @endcan

                            </td>
                        </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-slate-100 px-6 py-4 sm:px-8">
                {{ $this->patients->links() }}
            </div>

        </section>
    </div>
</div>