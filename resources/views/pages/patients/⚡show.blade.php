<?php

use App\Domains\Patient\UseCases\GetPatientMedicalDocumentsUseCase\GetPatientMedicalDocumentsUseCase;
use App\Domains\Patient\UseCases\ShowPatientUseCase\ShowPatientUseCase;
use App\Models\Patient;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Patient')] class extends Component
{
    protected ShowPatientUseCase $showPatientUseCase;

    protected GetPatientMedicalDocumentsUseCase $getPatientMedicalDocumentsUseCase;

    public int $patient_id;

    public function boot(
        ShowPatientUseCase $showPatientUseCase,
        GetPatientMedicalDocumentsUseCase $getPatientMedicalDocumentsUseCase
    ): void {
        $this->showPatientUseCase = $showPatientUseCase;

        $this->getPatientMedicalDocumentsUseCase = $getPatientMedicalDocumentsUseCase;
    }

    public function mount(string $id): void
    {
        $patient = Patient::findOrFail($id);

        $this->authorize('view', $patient);

        $this->patient_id = (int) $id;
    }

    #[Computed]
    public function patient()
    {
        return $this->showPatientUseCase->execute(
            $this->patient_id
        );
    }

    #[Computed]
    public function medicalDocuments()
    {
        return $this->getPatientMedicalDocumentsUseCase->execute(
            $this->patient_id
        );
    }
};

?>
<div class="min-h-screen bg-slate-50/70 pb-10">
    <div class="mx-auto max-w-7xl space-y-7">

        {{-- Page Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <a href="{{ route('dashboard') }}" wire:navigate class="transition hover:text-blue-600">
                        Dashboard
                    </a>
                    <span>/</span>
                    <a href="{{ route('patients.index') }}" wire:navigate class="transition hover:text-blue-600">
                        Patients
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Patient Details</span>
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
                            Patient Details
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            View patient profile and medical documents.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('patients.index') }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7" />
                </svg>

                Back to Patients
            </a>
        </div>

        {{-- Patient Profile --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-7">

                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-2xl font-bold text-blue-700">
                        {{ strtoupper(substr($this->patient->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Patient Profile
                        </p>

                        <h2 class="mt-1 text-xl font-bold text-slate-800 sm:text-2xl">
                            {{ $this->patient->name }}
                        </h2>

                        <p class="mt-1 text-sm font-medium text-blue-600">
                            {{ $this->patient->patient_number }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">

                    @if ($this->patient->is_active)
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Active Patient
                    </span>
                    @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        Inactive Patient
                    </span>
                    @endif

                    @can('update', App\Models\Patient::find($this->patient_id))
                    <a href="{{ route('patients.update', ['id' => $this->patient->id]) }}"
                        wire:navigate
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1-1-4 11.5-11.5z" />
                        </svg>

                        Edit Patient
                    </a>
                    @endcan

                </div>
            </div>

            {{-- Patient Information --}}
            <div class="p-6 sm:p-8">

                <div class="mb-5">
                    <h3 class="font-bold text-slate-800">
                        Personal Information
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Basic identification and contact information.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Patient ID --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Patient ID
                        </p>
                        <p class="mt-2 text-lg font-bold text-slate-800">
                            #{{ $this->patient->id }}
                        </p>
                    </div>

                    {{-- Patient Number --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Patient Number
                        </p>
                        <p class="mt-2 text-lg font-bold text-blue-700">
                            {{ $this->patient->patient_number }}
                        </p>
                    </div>

                    {{-- Full Name --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Full Name
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ $this->patient->name }}
                        </p>
                    </div>

                    {{-- Phone --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Phone Number
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ $this->patient->phone ?: '—' }}
                        </p>
                    </div>

                    {{-- Email --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Email Address
                        </p>
                        <p class="mt-2 break-all text-base font-semibold text-slate-800">
                            {{ $this->patient->email ?: 'No email provided' }}
                        </p>
                    </div>

                    {{-- Gender --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Gender
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ ucfirst($this->patient->gender) }}
                        </p>
                    </div>

                    {{-- Date Of Birth --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Date Of Birth
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ $this->patient->date_of_birth?->format('Y-m-d') ?? '—' }}
                        </p>
                    </div>

                    {{-- National ID --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            National ID
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ $this->patient->national_id ?: '—' }}
                        </p>
                    </div>

                    {{-- Address --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5 sm:col-span-2 lg:col-span-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Address
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-800">
                            {{ $this->patient->address ?: 'No address provided' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Record Information --}}
            <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-6 sm:px-8">
                <h3 class="mb-4 font-bold text-slate-800">
                    Record Information
                </h3>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Created By
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-700">
                            {{ $this->patient->creator_name ?: '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Created At
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-700">
                            {{ $this->patient->created_at?->format('M d, Y - H:i') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Last Updated
                        </p>
                        <p class="mt-2 text-sm font-semibold text-slate-700">
                            {{ $this->patient->updated_at?->format('M d, Y - H:i') ?? '—' }}
                        </p>
                    </div>

                </div>
            </div>

        </section>

        {{-- Medical Documents --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                <div>
                    <div class="flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <h3 class="font-bold text-slate-800">
                            Medical Documents
                        </h3>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Documents uploaded for this patient.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-500">
                    Medical Records
                </div>
            </div>

            <div class="p-6 sm:p-8">

                @forelse ($this->medicalDocuments as $document)

                <div wire:key="medical-document-{{ $document->id }}"
                    class="mb-3 flex flex-col gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-blue-50/20 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="break-all text-sm font-semibold text-slate-800">
                                {{ $document->file_name }}
                            </p>

                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-400">
                                <span>{{ $document->mime_type }}</span>
                                <span>{{ number_format($document->size / 1024, 1) }} KB</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">

                        <a href="{{ route('patients.documents.view', [
                                'patient' => $this->patient->id,
                                'media' => $document->id,
                            ]) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>

                            View
                        </a>

                        <a href="{{ route('patients.documents.download', [
                                'patient' => $this->patient->id,
                                'media' => $document->id,
                            ]) }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3" />
                            </svg>

                            Download
                        </a>

                    </div>
                </div>

                @empty

                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-12 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                        </svg>
                    </div>

                    <h4 class="mt-4 font-bold text-slate-700">
                        No Medical Documents
                    </h4>

                    <p class="mt-1 text-sm text-slate-400">
                        There are no medical documents uploaded for this patient yet.
                    </p>
                </div>

                @endforelse

            </div>
        </section>

    </div>
</div>