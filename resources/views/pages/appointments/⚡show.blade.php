<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Appointment\UseCases\ShowAppointmentUseCase\ShowAppointmentUseCase;
use App\Domains\Prescription\DTOs\Prescription\PrescriptionDTO;
use App\Domains\Prescription\UseCases\Prescription\CreatePrescriptionUseCase;
use App\Models\Appointment;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Appointment')] class extends Component
{
    use FlashMessageException;

    protected ShowAppointmentUseCase $showAppointmentUseCase;

    protected CreatePrescriptionUseCase $createPrescriptionUseCase;

    public int $appointment_id;

    public function boot(
        ShowAppointmentUseCase $showAppointmentUseCase,
        CreatePrescriptionUseCase $createPrescriptionUseCase,
    ): void {
        $this->showAppointmentUseCase = $showAppointmentUseCase;
        $this->createPrescriptionUseCase = $createPrescriptionUseCase;
    }

    public function mount(string $id): void
    {
        $this->authorize('view', Appointment::class);
        
        $this->appointment_id = (int) $id;
    }

    #[Computed]
    public function appointment()
    {
        return $this->showAppointmentUseCase->execute(
            $this->appointment_id
        );
    }

    public function createPrescription()
    {
        $this->resetErrorBag('general');

        try {
            $dto = PrescriptionDTO::fromArray([
                'patient_id'     => $this->appointment->patient_id,
                'doctor_id'      => $this->appointment->doctor_id,
                'appointment_id' => $this->appointment_id,
            ]);

            $prescription = $this->createPrescriptionUseCase->execute($dto);

            return $this->redirectRoute(
                'prescriptions.items.create',
                ['prescription' => $prescription->id],
                navigate: true
            );
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }
};

?>
<div class="min-h-screen bg-slate-50/70 pb-10">
    <div class="mx-auto max-w-6xl space-y-7">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <a href="{{ route('appointments.index') }}"
                        wire:navigate
                        class="transition hover:text-teal-600">
                        Appointments
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Appointment Details</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                            Appointment Details
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            View and manage appointment information.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('appointments.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7" />
                </svg>
                Back to Appointments
            </a>
        </div>


        {{-- Appointment Overview --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Appointment Reference
                        </p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-800">
                            #{{ $this->appointment->id }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $this->appointment->appointment_date->format('l, F d, Y') }}
                        </p>
                    </div>
                </div>

                <div>
                    @switch($this->appointment->status)

                    @case('scheduled')
                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        Scheduled
                    </span>
                    @break

                    @case('confirmed')
                    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700">
                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                        Confirmed
                    </span>
                    @break

                    @case('completed')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Completed
                    </span>
                    @break

                    @case('cancelled')
                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        Cancelled
                    </span>
                    @break

                    @case('no_show')
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        No Show
                    </span>
                    @break

                    @default
                    <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                        Unknown
                    </span>
                    @endswitch
                </div>
            </div>

            {{-- Schedule Highlight --}}
            <div class="grid grid-cols-1 gap-4 bg-slate-50/70 p-6 sm:grid-cols-3 sm:px-8">

                <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Appointment Date</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">
                            {{ $this->appointment->appointment_date->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8"
                                d="M12 7v5l3 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Start Time</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">
                            {{ $this->appointment->start_time->format('H:i') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8"
                                d="M12 7v5l3 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">End Time</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">
                            {{ $this->appointment->end_time->format('H:i') }}
                        </p>
                    </div>
                </div>

            </div>
        </section>


        {{-- Participants --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm9 0a4 4 0 100-8m4 18v-2a4 4 0 00-3-3.87" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">Appointment Participants</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Doctor, patient and department information.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Doctor --}}
                <div class="rounded-xl border border-slate-200 p-5 transition hover:border-teal-200">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">
                            {{ strtoupper(substr($this->appointment->doctor_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Assigned Doctor
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $this->appointment->doctor_name }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Patient --}}
                <div class="rounded-xl border border-slate-200 p-5 transition hover:border-teal-200">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-lg font-bold text-violet-700">
                            {{ strtoupper(substr($this->appointment->patient_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Patient
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $this->appointment->patient_name }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Department --}}
                <div class="rounded-xl border border-slate-200 p-5 sm:col-span-2">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Department
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $this->appointment->department_name }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        {{-- Appointment Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">Appointment Information</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Reason and additional notes.
                    </p>
                </div>
            </div>

            <div class="space-y-5 p-6 sm:p-8">

                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Reason for Visit
                    </p>
                    <div class="rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                        {{ $this->appointment->reason ?: 'No reason provided.' }}
                    </div>
                </div>

                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Additional Notes
                    </p>
                    <div class="min-h-20 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                        <p class="whitespace-pre-line">
                            {{ $this->appointment->notes ?: 'No notes provided.' }}
                        </p>
                    </div>
                </div>

            </div>
        </section>


        {{-- Audit Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-bold text-slate-800">Record Information</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Appointment creation and modification details.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-3 sm:p-8">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Created By
                    </p>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ $this->appointment->creator_name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Created At
                    </p>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ $this->appointment->created_at->format('M d, Y - H:i:s') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Last Updated
                    </p>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ $this->appointment->updated_at->format('M d, Y - H:i:s') }}
                    </p>
                </div>

            </div>
        </section>

        @if ($errors->has('general'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first('general') }}
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-8">

            <a href="{{ route('appointments.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </a>

            <div class="flex flex-col gap-3 sm:flex-row">

                <a href="{{ route('appointments.update', ['id' => $this->appointment->id]) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4 11.5-11.5z" />
                    </svg>
                    Update Appointment
                </a>

                <button
                    type="button"
                    wire:click="createPrescription"
                    wire:loading.attr="disabled"
                    wire:target="createPrescription"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-500/20 disabled:cursor-not-allowed disabled:opacity-60">

                    <svg wire:loading.remove wire:target="createPrescription"
                        class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>

                    <svg wire:loading wire:target="createPrescription"
                        class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                    </svg>

                    <span wire:loading.remove wire:target="createPrescription">
                        Create Prescription
                    </span>

                    <span wire:loading wire:target="createPrescription">
                        Opening...
                    </span>
                </button>

            </div>
        </div>

    </div>
</div>