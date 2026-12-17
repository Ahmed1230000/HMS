<?php

use App\Domains\Prescription\DTOs\Prescription\IndexPrescriptionDTO;
use App\Domains\Prescription\UseCases\IndexPrescriptionUseCase\IndexPrescriptionUseCase;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.dashboard')] #[Title('Prescription')] class extends Component
{
    use WithPagination;

    protected IndexPrescriptionUseCase $indexPrescriptionUseCase;

    public function boot(
        IndexPrescriptionUseCase $indexPrescriptionUseCase
    ): void {
        $this->indexPrescriptionUseCase = $indexPrescriptionUseCase;
    }
    public function index()
    {
        return $this->indexPrescriptionUseCase->execute();
    }
};
?>
<div class="mx-auto max-w-7xl space-y-7">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <span class="text-teal-700">Clinical Management</span>
                <span>/</span>
                <span class="font-medium text-slate-700">Prescriptions</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Prescriptions
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Review and manage patient prescriptions.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 3h6a2 2 0 012 2v1h2v15H5V6h2V5a2 2 0 012-2zm0 3h6V5H9v1zm0 5h6m-6 4h6m-6 4h3" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Prescriptions Table --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:px-8">
            <h2 class="font-semibold text-slate-800">
                Prescription Records
            </h2>
            <p class="text-sm text-slate-500">
                A list of prescriptions issued for patients.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">Prescription ID</th>
                        <th class="px-6 py-4">Patient</th>
                        <th class="px-6 py-4">Doctor</th>
                        <th class="px-6 py-4">Appointment</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Created At</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($this->index() as $prescription)

                    <tr wire:key="prescription-{{ $prescription->id }}"
                        class="transition hover:bg-slate-50/80">

                        {{-- ID --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            <span class="font-semibold text-slate-800">
                                #{{ $prescription->id }}
                            </span>
                        </td>

                        {{-- Patient --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-semibold text-blue-700">
                                    {{ strtoupper(substr($prescription->patient_name ?? 'P', 0, 1)) }}
                                </div>
                                <span class="font-medium text-slate-700">
                                    {{ $prescription->patient_name }}
                                </span>
                            </div>
                        </td>

                        {{-- Doctor --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-teal-50 text-sm font-semibold text-teal-700">
                                    {{ strtoupper(substr($prescription->doctor_name ?? 'D', 0, 1)) }}
                                </div>
                                <span class="font-medium text-slate-700">
                                    {{ $prescription->doctor_name }}
                                </span>
                            </div>
                        </td>

                        {{-- Appointment --}}
                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                </svg>
                                {{ $prescription->appointment_date }}
                            </div>
                        </td>

                        {{-- Status --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            @if ($prescription->status === 'active')
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Active
                            </span>
                            @elseif ($prescription->status === 'cancelled')
                            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                Cancelled
                            </span>
                            @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                                {{ ucfirst($prescription->status) }}
                            </span>
                            @endif
                        </td>

                        {{-- Created At --}}
                        <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                            {{ $prescription->created_at }}
                        </td>

                        {{-- Actions --}}
                        <td class="whitespace-nowrap px-6 py-4 text-right">
                            <a
                                href="{{ route('prescriptions.show', $prescription->id) }}"
                                wire:navigate
                                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700">

                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                </svg>

                                View Details
                            </a>
                        </td>

                    </tr>

                    @empty

                    {{-- Empty State --}}
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">

                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 3h6a2 2 0 012 2v1h2v15H5V6h2V5a2 2 0 012-2zm0 3h6V5H9v1zm0 5h6m-6 4h6" />
                                    </svg>
                                </div>

                                <h3 class="text-base font-semibold text-slate-800">
                                    No Prescriptions Found
                                </h3>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    There are currently no prescriptions to display.
                                </p>
                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="border-t border-slate-100 bg-white px-6 py-4 sm:px-8">
            {{ $this->index()->links() }}
        </div>

    </section>

</div>