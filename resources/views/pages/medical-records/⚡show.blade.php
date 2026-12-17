<?php

use App\Domains\MedicalRecord\DTOs\MedicalRecord\ShowMedicalRecordDTO;
use App\Domains\MedicalRecord\UseCases\ShowMedicalRecordUseCase\ShowMedicalRecordUseCase;
use App\Models\MedicalRecord;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Medical Record')] class extends Component
{
    protected ShowMedicalRecordUseCase $showMedicalRecordUseCase;

    public int $medical_record_id;

    public MedicalRecord $record;

    public function boot(
        ShowMedicalRecordUseCase $showMedicalRecordUseCase
    ): void {
        $this->showMedicalRecordUseCase = $showMedicalRecordUseCase;
    }

    public function mount(string $id): void
    {
        $this->medical_record_id = (int) $id;

        $this->record = MedicalRecord::query()
            ->findOrFail($this->medical_record_id);

        $this->authorize('view', $this->record);
    }

    #[Computed]
    public function medicalRecord(): ShowMedicalRecordDTO
    {
        return $this->showMedicalRecordUseCase->execute(
            $this->medical_record_id
        );
    }
};
?>
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('medical-records.index') }}" wire:navigate class="hover:text-blue-600">
                    Medical Records
                </a>
                <span>/</span>
                <span class="font-medium text-slate-700">Record Details</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Medical Record
                <span class="text-blue-600">#{{ $this->medicalRecord->id }}</span>
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Patient clinical documentation and record details.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('medical-records.index') }}" wire:navigate
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                Back to Records
            </a>

            @can('update', $record)
            <a href="{{ route('medical-records.update', ['id' => $this->medicalRecord->id]) }}"
                wire:navigate
                class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                Edit Record
            </a>
            @endcan
        </div>
    </div>

    {{-- Record Summary --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-200 bg-slate-50/70 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 12h6m-6 4h6M9 4h6l4 4v12H5V4h4z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Medical Record
                    </p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">
                        #{{ $this->medicalRecord->id }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $this->medicalRecord->patient_name ?: 'Unknown Patient' }}
                    </p>
                </div>
            </div>

            @if ($this->medicalRecord->status?->value === 'draft')
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                Draft
            </span>
            @elseif ($this->medicalRecord->status?->value === 'finalized')
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Finalized
            </span>
            @endif
        </div>

        {{-- Patient Information --}}
        <div class="p-6">
            <div class="mb-5 flex items-center gap-2">
                <div class="h-8 w-1 rounded-full bg-blue-600"></div>
                <h3 class="text-base font-bold text-slate-900">Patient Information</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Patient Name</p>
                    <p class="mt-2 font-semibold text-slate-900">
                        {{ $this->medicalRecord->patient_name ?: 'Unknown' }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone Number</p>
                    <p class="mt-2 font-semibold text-slate-900">
                        {{ $this->medicalRecord->patient_phone ?: 'Not provided' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-200"></div>

        {{-- Clinical Information --}}
        <div class="space-y-5 p-6">
            <div class="flex items-center gap-2">
                <div class="h-8 w-1 rounded-full bg-blue-600"></div>
                <h3 class="text-base font-bold text-slate-900">Clinical Information</h3>
            </div>

            @foreach ([
            'Chief Complaint' => $this->medicalRecord->chief_complaint,
            'Diagnosis' => $this->medicalRecord->diagnosis,
            'Clinical Notes' => $this->medicalRecord->clinical_notes,
            'Treatment Plan' => $this->medicalRecord->treatment_plan,
            ] as $label => $value)
            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    {{ $label }}
                </p>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">
                    {{ filled($value) ? $value : 'No information provided.' }}
                </p>
            </div>
            @endforeach
        </div>

        <div class="border-t border-slate-200"></div>

        {{-- Audit Information --}}
        <div class="bg-slate-50/70 p-6">
            <div class="mb-5 flex items-center gap-2">
                <div class="h-8 w-1 rounded-full bg-slate-400"></div>
                <h3 class="text-base font-bold text-slate-900">Record Information</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created By</p>
                    <p class="mt-2 text-sm font-semibold text-slate-800">
                        {{ $this->medicalRecord->creator_name ?: 'Unknown' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created At</p>
                    <p class="mt-2 text-sm font-semibold text-slate-800">
                        {{ $this->medicalRecord->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last Updated</p>
                    <p class="mt-2 text-sm font-semibold text-slate-800">
                        {{ $this->medicalRecord->updated_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>