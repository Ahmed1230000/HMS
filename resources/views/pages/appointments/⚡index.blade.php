<?php

use App\Domains\Appointment\UseCases\Appointment\DeleteAppointmentUseCase;
use App\Domains\Appointment\UseCases\ListAppointmentsUseCase\ListAppointmentsUseCase;
use App\Models\Appointment;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Appointments')] class extends Component
{
    protected ListAppointmentsUseCase $listAppointmentsUseCase;

    protected DeleteAppointmentUseCase $deleteAppointmentUseCase;

    public function boot(
        ListAppointmentsUseCase $listAppointmentsUseCase,
        DeleteAppointmentUseCase $deleteAppointmentUseCase
    ): void {
        $this->listAppointmentsUseCase = $listAppointmentsUseCase;

        $this->deleteAppointmentUseCase = $deleteAppointmentUseCase;
    }
    public function mount()
    {
        $this->authorize('viewAny', Appointment::class);
    }

    #[Computed]
    public function appointments()
    {
        return $this->listAppointmentsUseCase->execute();
    }

    public function delete(int|string $id): void
    {
        $appointment = Appointment::findOrFail($id);

        $this->authorize('delete', $appointment);

        try {
            $this->deleteAppointmentUseCase->execute((int) $id);

            unset($this->appointments);

            session()->flash(
                'success',
                'Appointment deleted successfully.'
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
<div class="min-h-screen bg-slate-50/70 pb-10">
    <div class="mx-auto max-w-7xl space-y-7">

        {{-- Page Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <span>Dashboard</span>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Appointments</span>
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
                            Appointments
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage and monitor hospital appointments.
                        </p>
                    </div>
                </div>
            </div>

            @can('create',Appointment::class)

            <a href="{{ route('appointments.create') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-500/20">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 5v14m-7-7h14" />
                </svg>
                Create Appointment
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
        @error('appointment')
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
            </svg>
            <span>{{ $message }}</span>
        </div>
        @enderror

        {{-- Table Card --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <div>
                    <h2 class="font-bold text-slate-800">All Appointments</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View appointment details and manage scheduled visits.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-teal-500"></span>
                    Appointment Records
                </div>
            </div>

            {{-- Responsive Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-[1050px] w-full text-left">

                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Appointment
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Doctor
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Patient
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Department
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Date & Time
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

                        @forelse ($this->appointments as $appointment)

                        <tr wire:key="appointment-{{ $appointment->id }}"
                            class="transition hover:bg-slate-50/70">

                            {{-- Appointment ID --}}
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800">
                                    #{{ $appointment->id }}
                                </span>
                                <p class="mt-1 text-xs text-slate-400">
                                    Appointment
                                </p>
                            </td>

                            {{-- Doctor --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">
                                        {{ strtoupper(substr($appointment->doctor_name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ $appointment->doctor_name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Patient --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-sm font-bold text-violet-700">
                                        {{ strtoupper(substr($appointment->patient_name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ $appointment->patient_name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Department --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                    {{ $appointment->department_name }}
                                </span>
                            </td>

                            {{-- Date & Time --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $appointment->appointment_date->format('M d, Y') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $appointment->start_time->format('H:i') }}
                                    -
                                    {{ $appointment->end_time->format('H:i') }}
                                </p>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @switch($appointment->status)

                                @case('scheduled')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                    Scheduled
                                </span>
                                @break

                                @case('confirmed')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                    Confirmed
                                </span>
                                @break

                                @case('completed')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Completed
                                </span>
                                @break

                                @case('cancelled')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                    Cancelled
                                </span>
                                @break

                                @case('no_show')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    No Show
                                </span>
                                @break

                                @default
                                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                    Unknown
                                </span>

                                @endswitch
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @can('view',$appointment->id)

                                    <a href="{{ route('appointments.show', $appointment->id) }}"
                                        wire:navigate
                                        title="View appointment"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                        </svg>
                                    </a>
                                    @endcan

                                    @can('update',$appointment->id)
                                    <a href="{{ route('appointments.update', $appointment->id) }}"
                                        wire:navigate
                                        title="Update appointment"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4 11.5-11.5z" />
                                        </svg>
                                    </a>
                                    @endcan
                                    @can('delete',$appointment->id)

                                    <button
                                        type="button"
                                        wire:click="delete({{ $appointment->id }})"
                                        wire:confirm="Are you sure you want to delete this appointment?"
                                        wire:loading.attr="disabled"
                                        wire:target="delete({{ $appointment->id }})"
                                        title="Delete appointment"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 disabled:opacity-50">

                                        <svg wire:loading.remove
                                            wire:target="delete({{ $appointment->id }})"
                                            class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 6h18m-2 0-1 14H6L5 6m3 0V4a1 1 0 011-1h6a1 1 0 011 1v2m-5 4v6m4-6v6" />
                                        </svg>

                                        <svg wire:loading
                                            wire:target="delete({{ $appointment->id }})"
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
                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-slate-700">
                                    No appointments found
                                </h3>
                                <p class="mt-1 text-sm text-slate-400">
                                    There are no appointment records to display yet.
                                </p>

                                <a href="{{ route('appointments.create') }}"
                                    wire:navigate
                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 5v14m-7-7h14" />
                                    </svg>
                                    Create First Appointment
                                </a>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-slate-100 px-6 py-4 sm:px-8">
                {{ $this->appointments->links() }}
            </div>

        </section>
    </div>
</div>