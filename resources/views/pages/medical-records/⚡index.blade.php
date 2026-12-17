<?php

use App\Domains\MedicalRecord\UseCases\ListMedicalRecordsUseCase\ListMedicalRecordsUseCase;
use App\Models\MedicalRecord;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Medical Records')] class extends Component
{
    protected ListMedicalRecordsUseCase $listMedicalRecordsUseCase;

    public function boot(
        ListMedicalRecordsUseCase $listMedicalRecordsUseCase
    ): void {
        $this->listMedicalRecordsUseCase = $listMedicalRecordsUseCase;
    }

    public function mount(): void
    {
        $this->authorize('viewAny', \App\Models\MedicalRecord::class);
    }

    #[Computed]
    public function medicalRecords()
    {
        return $this->listMedicalRecordsUseCase->execute();
    }
};
?>

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <span>Clinical Management</span>
                <span>/</span>
                <span class="font-medium text-slate-700">Medical Records</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Medical Records
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Review and manage patient medical documentation.
            </p>
        </div>

        @can('create', \App\Models\MedicalRecord::class)
        <a href="{{ route('medical-records.create') }}"
            wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4v16m8-8H4" />
            </svg>
            Create Medical Record
        </a>
        @endcan
    </div>

    {{-- Records Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">
                    Patient Records
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Medical documentation and clinical information.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                {{ $this->medicalRecords->total() }} Records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Record
                        </th>
                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Patient
                        </th>
                        <th class="min-w-48 px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Chief Complaint
                        </th>
                        <th class="min-w-48 px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Diagnosis
                        </th>
                        <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>
                        <th class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($this->medicalRecords as $medicalRecord)
                    <tr wire:key="medical-record-{{ $medicalRecord->id }}"
                        class="transition hover:bg-slate-50/80">

                        <td class="whitespace-nowrap px-6 py-4">
                            <span class="font-semibold text-slate-900">
                                #{{ $medicalRecord->id }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">
                            <div class="font-medium text-slate-800">
                                Patient #{{ $medicalRecord->patient_id }}
                            </div>
                            <div class="mt-1 text-xs text-slate-500">
                                Patient ID: {{ $medicalRecord->patient_id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <p class="max-w-xs truncate text-sm text-slate-600">
                                {{ $medicalRecord->chief_complaint ?: '—' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <p class="max-w-xs truncate text-sm text-slate-600">
                                {{ $medicalRecord->diagnosis ?: '—' }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">
                            @if ($medicalRecord->status?->value === 'draft')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Draft
                            </span>
                            @elseif ($medicalRecord->status?->value === 'finalized')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Finalized
                            </span>
                            @else
                            <span class="text-xs text-slate-500">Unknown</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                @can('show-medical-record')
                                <a href="{{ route('medical-records.show', $medicalRecord->id) }}"
                                    wire:navigate
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                                    View
                                </a>
                                @endcan

                                @can('update-medical-record')
                                <a href="{{ route('medical-records.update', $medicalRecord->id) }}"
                                    wire:navigate
                                    class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                    Update
                                </a>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                                <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M9 12h6m-6 4h6M9 4h6l4 4v12H5V4h4z" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-sm font-semibold text-slate-900">
                                No medical records found
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Medical records will appear here once they are created.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->medicalRecords->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $this->medicalRecords->links() }}
        </div>
        @endif
    </div>
</div>