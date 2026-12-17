<?php

use App\Domains\Appointment\DTOs\Appointment\AppointmentDTO;
use App\Domains\Appointment\UseCases\Appointment\CreateAppointmentUseCase;
use App\Domains\Employee\UseCases\ListDoctorsUseCase\ListDoctorsUseCase;
use App\Domains\Patient\UseCases\ListPatientsUseCase\ListPatientsUseCase;
use App\Models\Appointment;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Appointment')] class extends Component
{
    protected CreateAppointmentUseCase $createAppointmentUseCase;

    protected ListDoctorsUseCase $listDoctorsUseCase;

    protected ListPatientsUseCase $listPatientsUseCase;

    public array $doctors = [];

    public string $doctor_id = '';

    public string $patient_id = '';

    public string $department_id = '';

    public string $appointment_date = '';

    public string $start_time = '';

    public string $end_time = '';

    public string $reason = '';

    public string $notes = '';

    public function boot(
        CreateAppointmentUseCase $createAppointmentUseCase,
        ListDoctorsUseCase $listDoctorsUseCase,
        ListPatientsUseCase $listPatientsUseCase
    ): void {
        $this->createAppointmentUseCase = $createAppointmentUseCase;

        $this->listDoctorsUseCase = $listDoctorsUseCase;

        $this->listPatientsUseCase = $listPatientsUseCase;
    }
    public function mount(): void
    {
        $this->authorize('create', Appointment::class);
        
        $this->doctors = $this->listDoctorsUseCase->execute();
    }

    protected function rules(): array
    {
        return [
            'doctor_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'patient_id' => [
                'required',
                'integer',
                'exists:patients,id',
            ],

            // 'department_id' => [
            //     'required',
            //     'integer',
            //     'exists:departments,id',
            // ],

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

    public function create()
    {
        $validated = $this->validate($this->rules());

        try {
            $dto = AppointmentDTO::fromArray($validated);

            $this->createAppointmentUseCase->execute($dto);

            session()->flash(
                'success',
                'Appointment created successfully.'
            );

            return redirect()->route(
                'appointments.index'
            );
        } catch (\Throwable $exception) {

            $this->addError(
                'appointment',
                $exception->getMessage()
            );
        }
    }
    public function patients()
    {
        return $this->listPatientsUseCase->execute();
    }
};
?>
<div class="min-h-screen bg-slate-50/70 pb-10">
    <div class="mx-auto max-w-6xl space-y-7">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <a href="{{ route('appointments.index') }}"
                        wire:navigate
                        class="transition hover:text-teal-600">
                        Appointments
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Create New</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 14v4m-2-2h4" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                            Create Appointment
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Schedule and manage a new patient appointment.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('appointments.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Appointments
            </a>
        </div>


        {{-- General Error --}}
        @error('appointment')
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
            </svg>
            <div>
                <p class="font-semibold">Unable to create appointment</p>
                <p class="mt-1">{{ $message }}</p>
            </div>
        </div>
        @enderror


        <form wire:submit="create" class="space-y-6">

            {{-- Participants --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm9 0a4 4 0 100-8m4 18v-2a4 4 0 00-3-3.87" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Appointment Participants
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Select the patient and doctor for this appointment.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                    {{-- Patient --}}
                    <div>
                        <label for="patient_id"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Patient <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="patient_id"
                            wire:model.live="patient_id"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('patient_id') border-red-400 @enderror">

                            <option value="">Choose a patient</option>

                            @foreach ($this->patients() as $patient)
                            @if ($patient->is_active)
                            <option value="{{ $patient->id }}">
                                #{{ $patient->patient_number }} - {{ $patient->name }}
                            </option>
                            @endif
                            @endforeach
                        </select>

                        <p class="mt-2 text-xs text-slate-400">
                            Select an active patient from the registered patients.
                        </p>

                        @error('patient_id')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>


                    {{-- Doctor --}}
                    <div>
                        <label for="doctor_id"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Doctor <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="doctor_id"
                            wire:model="doctor_id"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('doctor_id') border-red-400 @enderror">

                            <option value="">Choose a doctor</option>

                            @foreach ($doctors as $id => $doctor)
                            <option value="{{ $id }}">
                                {{ $doctor }}
                            </option>
                            @endforeach
                        </select>

                        <p class="mt-2 text-xs text-slate-400">
                            Only available doctors are listed.
                        </p>

                        @error('doctor_id')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>


                    {{-- Department --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Department
                        </label>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-teal-600 shadow-sm">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    Automatically assigned
                                </p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    The department is determined by the selected doctor's department.
                                </p>
                            </div>

                            <span class="ml-auto rounded-lg bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700">
                                Automatic
                            </span>
                        </div>
                    </div>

                </div>
            </section>


            {{-- Schedule --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Appointment Schedule</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Choose the date and time of the consultation.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-3 sm:p-8">

                    {{-- Date --}}
                    <div>
                        <label for="appointment_date"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Appointment Date <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="appointment_date"
                            type="date"
                            wire:model.live="appointment_date"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('appointment_date') border-red-400 @enderror">

                        @error('appointment_date')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>


                    {{-- Start Time --}}
                    <div>
                        <label for="start_time"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Start Time <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="start_time"
                            type="time"
                            wire:model.live="start_time"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('start_time') border-red-400 @enderror">

                        @error('start_time')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>


                    {{-- End Time --}}
                    <div>
                        <label for="end_time"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            End Time <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="end_time"
                            type="time"
                            wire:model.live="end_time"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('end_time') border-red-400 @enderror">

                        @error('end_time')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                </div>
            </section>


            {{-- Appointment Details --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Appointment Details</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Add the reason and any additional information.
                        </p>
                    </div>
                </div>

                <div class="space-y-6 p-6 sm:p-8">

                    {{-- Reason --}}
                    <div>
                        <label for="reason"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Reason for Visit
                        </label>

                        <input
                            id="reason"
                            type="text"
                            wire:model.live="reason"
                            placeholder="e.g. General consultation, follow-up, medical checkup..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('reason') border-red-400 @enderror">

                        @error('reason')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>


                    {{-- Notes --}}
                    <div>
                        <label for="notes"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Additional Notes
                        </label>

                        <textarea
                            id="notes"
                            wire:model.live="notes"
                            rows="5"
                            placeholder="Add any relevant notes or instructions for this appointment..."
                            class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 @error('notes') border-red-400 @enderror"></textarea>

                        @error('notes')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                </div>
            </section>


            {{-- Form Actions --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-8">

                <p class="text-xs text-slate-400">
                    <span class="text-red-500">*</span>
                    Required fields
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row">

                    <a href="{{ route('appointments.index') }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="create"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-7 py-3 text-sm font-semibold text-white shadow-sm shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-500/20 disabled:cursor-not-allowed disabled:opacity-60">

                        <svg wire:loading.remove
                            wire:target="create"
                            class="h-4 w-4"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>

                        <svg wire:loading
                            wire:target="create"
                            class="h-4 w-4 animate-spin"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                        </svg>

                        <span wire:loading.remove wire:target="create">
                            Create Appointment
                        </span>

                        <span wire:loading wire:target="create">
                            Creating Appointment...
                        </span>
                    </button>

                </div>
            </div>

        </form>
    </div>
</div>