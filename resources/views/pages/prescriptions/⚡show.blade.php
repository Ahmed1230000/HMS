<?php

use App\Domains\Prescription\DTOs\Prescription\ShowPrescriptionDTO;
use App\Domains\Prescription\UseCases\ShowPrescriptionUseCase\ShowPrescriptionUseCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Prescription')] class extends Component
{
    protected ShowPrescriptionUseCase $showPrescriptionUseCase;

    public int $prescription_id;

    public function boot(
        ShowPrescriptionUseCase $showPrescriptionUseCase
    ): void {
        $this->showPrescriptionUseCase = $showPrescriptionUseCase;
    }

    public function mount(string $id): void
    {
        $this->prescription_id = (int) $id;
    }

    #[Computed]
    public function prescription(): ShowPrescriptionDTO
    {
        return $this->showPrescriptionUseCase->execute(
            $this->prescription_id
        );
    }
};

?>
<div class="mx-auto max-w-5xl space-y-7">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('prescriptions.index') }}" wire:navigate class="hover:text-teal-700">
                    Prescriptions
                </a>
                <span>/</span>
                <span class="font-medium text-slate-700">Details</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Prescription Details
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Review prescription information and patient treatment records.
            </p>
        </div>

        <a
            href="{{ route('prescriptions.index') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Prescriptions
        </a>
    </div>

    {{-- Prescription Overview --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Prescription Header --}}
        <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-7">

            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 3h6a2 2 0 012 2v1h2v15H5V6h2V5a2 2 0 012-2zm0 3h6V5H9v1zm0 5h6m-6 4h6m-6 4h3" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Prescription Reference
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-slate-800">
                        #{{ $this->prescription->id }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Created {{ $this->prescription->created_at }}
                    </p>
                </div>
            </div>

            {{-- Status --}}
            <div>
                @switch($this->prescription->status)

                @case('active')
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Active
                </span>
                @break

                @case('cancelled')
                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 ring-1 ring-inset ring-red-200">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    Cancelled
                </span>
                @break

                @default
                <span class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                    {{ ucfirst($this->prescription->status) }}
                </span>

                @endswitch
            </div>

        </div>

        {{-- Prescription Information --}}
        <div class="p-6 sm:p-8">

            <div class="mb-5">
                <h3 class="font-semibold text-slate-800">
                    Prescription Information
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Basic information associated with this prescription.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Prescription ID --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M8 11h8M8 15h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Prescription ID
                    </p>
                    <p class="mt-2 text-lg font-bold text-slate-800">
                        #{{ $this->prescription->id }}
                    </p>
                </div>

                {{-- Status --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Status
                    </p>
                    <p class="mt-2 text-lg font-bold capitalize text-slate-800">
                        {{ $this->prescription->status }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Patient & Doctor --}}
        <div class="border-t border-slate-100 p-6 sm:p-8">

            <div class="mb-5">
                <h3 class="font-semibold text-slate-800">
                    Patient & Medical Staff
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Patient and doctor associated with this prescription.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Patient --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Patient
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $this->prescription->patient_name }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Doctor --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Doctor
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $this->prescription->doctor_name }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Appointment --}}
        <div class="border-t border-slate-100 p-6 sm:p-8">

            <div class="mb-5">
                <h3 class="font-semibold text-slate-800">
                    Related Appointment
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    The appointment associated with this prescription.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Appointment Date
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $this->prescription->appointment_date }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Audit Information --}}
        <div class="border-t border-slate-100 p-6 sm:p-8">

            <div class="mb-5">
                <h3 class="font-semibold text-slate-800">
                    Record Information
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Creation and modification details.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Created By --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Created By
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $this->prescription->created_by ?: 'N/A' }}
                    </p>
                </div>

                {{-- Created At --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Created At
                    </p>
                    <p class="mt-2 font-medium text-slate-700">
                        {{ $this->prescription->created_at }}
                    </p>
                </div>

                {{-- Updated At --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-5 sm:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Last Updated
                    </p>
                    <p class="mt-2 font-medium text-slate-700">
                        {{ $this->prescription->updated_at }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

            <a
                href="{{ route('prescriptions.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                Back to Prescriptions
            </a>

            <a
                href="{{ route('prescriptions.items.index', [
                    'prescription' => $this->prescription->id
                ]) }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800">

                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6" />
                </svg>

                View Prescription Items
            </a>

        </div>

    </section>

</div>