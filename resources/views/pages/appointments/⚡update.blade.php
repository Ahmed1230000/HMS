<?php

use App\Domains\Appointment\DTOs\Appointment\AppointmentDTO;
use App\Domains\Appointment\Entities\Appointment\AppointmentEntity;
use App\Domains\Appointment\Repositories\Contracts\Appointment\AppointmentRepositoryInterface;
use App\Domains\Appointment\UseCases\Appointment\UpdateAppointmentUseCase;
use App\Domains\Appointment\UseCases\CancelAppointmentUseCase\CancelAppointmentUseCase;
use App\Domains\Appointment\UseCases\CompleteAppointmentUseCase\CompleteAppointmentUseCase;
use App\Domains\Appointment\UseCases\ConfirmAppointmentUseCase\ConfirmAppointmentUseCase;
use App\Domains\Appointment\UseCases\ShowAppointmentUseCase\ShowAppointmentUseCase;
use App\Domains\Doctor\Repositories\Contracts\Doctor\DoctorRepositoryInterface;
use App\Domains\Patient\Repositories\Contracts\Patient\PatientRepositoryInterface;
use App\Domains\Department\Repositories\Contracts\Department\DepartmentRepositoryInterface;
use App\Models\Appointment;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Appointment')] class extends Component
{
    protected ShowAppointmentUseCase $showAppointmentUseCase;

    protected UpdateAppointmentUseCase $updateAppointmentUseCase;

    // protected DoctorRepositoryInterface $doctorRepository;

    protected PatientRepositoryInterface $patientRepository;

    protected DepartmentRepositoryInterface $departmentRepository;

    protected AppointmentRepositoryInterface $appointmentRepositoryInterface;

    protected ConfirmAppointmentUseCase $confirmAppointmentUseCase;

    protected CancelAppointmentUseCase $cancelAppointmentUseCase;

    protected CompleteAppointmentUseCase $completeAppointmentUseCase;

    public int $appointment_id;

    public string $appointment_date = '';

    public string $start_time = '';

    public string $end_time = '';

    public string $reason = '';

    public string $notes = '';

    public string $doctor_name = '';

    public string $patient_name = '';

    public string $department_name = '';

    public function boot(
        ShowAppointmentUseCase $showAppointmentUseCase,
        UpdateAppointmentUseCase $updateAppointmentUseCase,
        // DoctorRepositoryInterface $doctorRepository,
        PatientRepositoryInterface $patientRepository,
        DepartmentRepositoryInterface $departmentRepository,
        AppointmentRepositoryInterface $appointmentRepositoryInterface,
        ConfirmAppointmentUseCase $confirmAppointmentUseCase,
        CancelAppointmentUseCase $cancelAppointmentUseCase,
        CompleteAppointmentUseCase $completeAppointmentUseCase,

    ): void {
        $this->showAppointmentUseCase = $showAppointmentUseCase;

        $this->updateAppointmentUseCase = $updateAppointmentUseCase;

        // $this->doctorRepository = $doctorRepository;

        $this->patientRepository = $patientRepository;

        $this->departmentRepository = $departmentRepository;

        $this->appointmentRepositoryInterface = $appointmentRepositoryInterface;

        $this->confirmAppointmentUseCase = $confirmAppointmentUseCase;

        $this->cancelAppointmentUseCase = $cancelAppointmentUseCase;

        $this->completeAppointmentUseCase = $completeAppointmentUseCase;
    }

    public function mount(string $id): void
    {
        $this->authorize('update',Appointment::class);

        $this->appointment_id = (int) $id;

        $appointment = $this->appointmentRepositoryInterface->find(
            $this->appointment_id
        );

        $this->appointment_date = $appointment->appointment_date->format('Y-m-d');

        $this->start_time = $appointment->start_time->format('H:i');

        $this->end_time = $appointment->end_time->format('H:i');

        $this->reason = $appointment->reason ?? '';

        $this->notes = $appointment->notes ?? '';
    }
    /*
        |--------------------------------------------------------------------------
        | Read-only information
        |--------------------------------------------------------------------------
        */
    #[Computed]
    public function appointment()
    {
        return $this->showAppointmentUseCase->execute(
            $this->appointment_id
        );
    }

    protected function rules(): array
    {
        return [
            'appointment_date' => [
                'required',
                'date',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'reason' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function update()
    {
        $validated = $this->validate(
            $this->rules()
        );

        try {
            $appointmentEntity = $this->appointmentRepositoryInterface->find(
                $this->appointment_id
            );

            $dto = AppointmentDTO::fromArray($validated);

            $this->updateAppointmentUseCase->execute(
                $dto,
                $appointmentEntity
            );

            session()->flash(
                'success',
                'Appointment updated successfully.'
            );

            return redirect()->route(
                'appointments.show',
                ['id' => $this->appointment_id]
            );
        } catch (\Throwable $exception) {

            $this->addError(
                'appointment',
                $exception->getMessage()
            );
        }
    }
    public function confirm(): void
    {
        try {
            $this->confirmAppointmentUseCase->execute(
                $this->appointment_id
            );

            unset($this->appointment);

            session()->flash(
                'success',
                'Appointment confirmed successfully.'
            );
        } catch (\Throwable $exception) {
            $this->addError(
                'appointment',
                $exception->getMessage()
            );
        }
    }
    public function cancelAppointment(): void
    {
        try {
            $this->cancelAppointmentUseCase->execute(
                $this->appointment_id
            );

            unset($this->appointment);

            session()->flash(
                'success',
                'Appointment cancelled successfully.'
            );
        } catch (\Throwable $exception) {
            $this->addError(
                'appointment',
                $exception->getMessage()
            );
        }
    }
    public function complete(): void
    {
        try {
            $this->completeAppointmentUseCase->execute(
                $this->appointment_id
            );

            unset($this->appointment);

            session()->flash(
                'success',
                'Appointment completed successfully.'
            );
        } catch (\Throwable $exception) {
            $this->addError(
                'appointment',
                $exception->getMessage()
            );
        }
    }
};
?>
<div class="mx-auto max-w-5xl space-y-7">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('appointments.index') }}" wire:navigate class="hover:text-teal-700">
                    Appointments
                </a>
                <span>/</span>
                <a href="{{ route('appointments.show', ['id' => $appointment_id]) }}" wire:navigate class="hover:text-teal-700">
                    Details
                </a>
                <span>/</span>
                <span class="font-medium text-slate-700">Edit</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Edit Appointment
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Update the appointment schedule and additional details.
            </p>
        </div>

        <a
            href="{{ route('appointments.show', ['id' => $appointment_id]) }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Appointment
        </a>
    </div>

    {{-- Success Message --}}
    @if (session()->has('success'))
    <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- General Error --}}
    @error('appointment')
    <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
        </svg>
        {{ $message }}
    </div>
    @enderror

    <form wire:submit="update" class="space-y-6">

        {{-- Appointment Schedule --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800">Appointment Schedule</h2>
                    <p class="mt-1 text-sm text-slate-500">Set the date and consultation time.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-3 sm:p-8">

                {{-- Appointment Date --}}
                <div>
                    <label for="appointment_date" class="mb-2 block text-sm font-semibold text-slate-700">
                        Appointment Date <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="appointment_date"
                        type="date"
                        wire:model.live="appointment_date"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
                    @error('appointment_date')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Start Time --}}
                <div>
                    <label for="start_time" class="mb-2 block text-sm font-semibold text-slate-700">
                        Start Time <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="start_time"
                        type="time"
                        wire:model.live="start_time"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
                    @error('start_time')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- End Time --}}
                <div>
                    <label for="end_time" class="mb-2 block text-sm font-semibold text-slate-700">
                        End Time <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="end_time"
                        type="time"
                        wire:model.live="end_time"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
                    @error('end_time')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Appointment Details --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800">Appointment Details</h2>
                    <p class="mt-1 text-sm text-slate-500">Edit the reason and additional notes.</p>
                </div>
            </div>

            <div class="space-y-6 p-6 sm:p-8">

                {{-- Reason --}}
                <div>
                    <label for="reason" class="mb-2 block text-sm font-semibold text-slate-700">
                        Reason
                    </label>
                    <input
                        id="reason"
                        type="text"
                        wire:model.live="reason"
                        placeholder="e.g. Follow-up consultation"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
                    @error('reason')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Notes --}}
                <div>
                    <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">
                        Additional Notes
                    </label>
                    <textarea
                        id="notes"
                        wire:model.live="notes"
                        rows="5"
                        placeholder="Add any relevant information about this appointment..."
                        class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10"></textarea>
                    @error('notes')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Read-only Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800">Appointment Participants</h2>
                    <p class="mt-1 text-sm text-slate-500">These details cannot be changed from this page.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-3 sm:p-8">

                {{-- Doctor --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-teal-100 text-teal-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Doctor</p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $this->appointment->doctor_name ?? '—' }}
                    </p>
                </div>

                {{-- Patient --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Patient</p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $this->appointment->patient_name ?? '—' }}
                    </p>
                </div>

                {{-- Department --}}
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18m-4-12h.01M9 12h.01M9 16h.01m8-5h.01m0 4h.01m0 4h.01" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Department</p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $this->appointment->department_name ?? '—' }}
                    </p>
                </div>

            </div>

            <div class="border-t border-slate-100 bg-slate-50 px-6 py-4 sm:px-8">
                <p class="flex items-start gap-2 text-xs leading-5 text-slate-500">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Doctor, patient, department, and appointment status are managed separately and cannot be modified through the standard update form.
                </p>
            </div>
        </section>

        {{-- Appointment Status Actions --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-semibold text-slate-800">Appointment Status</h2>
                <p class="mt-1 text-sm text-slate-500">Manage the current appointment workflow.</p>
            </div>

            <div class="flex flex-col gap-4 p-6 sm:p-8">

                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium text-slate-500">Current status:</span>

                    @switch($this->appointment->status)
                    @case('scheduled')
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Scheduled
                    </span>
                    @break

                    @case('confirmed')
                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        Confirmed
                    </span>
                    @break

                    @case('completed')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Completed
                    </span>
                    @break

                    @case('cancelled')
                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        Cancelled
                    </span>
                    @break

                    @case('no_show')
                    <span class="inline-flex items-center gap-2 rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-700 ring-1 ring-inset ring-orange-200">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                        No Show
                    </span>
                    @break
                    @endswitch
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @switch($this->appointment->status)

                    @case('scheduled')
                    <button
                        type="button"
                        wire:click="confirm"
                        wire:confirm="Are you sure you want to confirm this appointment?"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Confirm Appointment
                    </button>

                    <button
                        type="button"
                        wire:click="cancelAppointment"
                        wire:confirm="Are you sure you want to cancel this appointment?"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Cancel Appointment
                    </button>
                    @break

                    @case('confirmed')
                    <button
                        type="button"
                        wire:click="complete"
                        wire:confirm="Are you sure you want to mark this appointment as completed?"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Mark as Completed
                    </button>

                    <button
                        type="button"
                        wire:click="cancelAppointment"
                        wire:confirm="Are you sure you want to cancel this appointment?"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Cancel Appointment
                    </button>
                    @break

                    @case('completed')
                    <span class="text-sm font-medium text-emerald-700">
                        This appointment has been completed.
                    </span>
                    @break

                    @case('cancelled')
                    <span class="text-sm font-medium text-red-700">
                        This appointment has been cancelled.
                    </span>
                    @break

                    @case('no_show')
                    <span class="text-sm font-medium text-orange-700">
                        This appointment was marked as no-show.
                    </span>
                    @break

                    @endswitch
                </div>
            </div>
        </section>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <a
                href="{{ route('appointments.show', ['id' => $appointment_id]) }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                Discard Changes
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 disabled:cursor-not-allowed disabled:opacity-50">

                <svg wire:loading.remove wire:target="update" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>

                <svg wire:loading wire:target="update" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>

                <span wire:loading.remove wire:target="update">Save Changes</span>
                <span wire:loading wire:target="update">Saving Changes...</span>
            </button>
        </div>

    </form>
</div>