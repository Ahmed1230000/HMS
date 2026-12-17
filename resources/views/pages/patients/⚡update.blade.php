<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Patient\DTOs\Patient\PatientDTO;
use App\Domains\Patient\Repositories\Contracts\Patient\PatientRepositoryInterface;
use App\Domains\Patient\UseCases\GetPatientMedicalDocumentsUseCase\GetPatientMedicalDocumentsUseCase;
use App\Domains\Patient\UseCases\Patient\UpdatePatientUseCase;
use App\Domains\Patient\UseCases\ShowPatientUseCase\ShowPatientUseCase;
use App\Domains\Patient\UseCases\UpdateMedicalDocumentUseCase\UpdateMedicalDocumentUseCase;
use App\Models\Patient;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.dashboard')] #[Title('Patient')] class extends Component
{
    use FlashMessageException;
    use WithFileUploads;

    protected UpdatePatientUseCase $updatePatientUseCase;

    protected PatientRepositoryInterface $patientRepositoryInterface;

    protected GetPatientMedicalDocumentsUseCase $getPatientMedicalDocumentsUseCase;

    protected UpdateMedicalDocumentUseCase $updateMedicalDocumentUseCase;

    public int $patient_id;

    public string $patient_number = '';

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $gender = '';

    public string $date_of_birth = '';

    public string $national_id = '';

    public string $address = '';

    public bool $is_active = true;

    /**
     * @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile>
     */
    public array $documentFiles = [];

    public function boot(
        UpdatePatientUseCase $updatePatientUseCase,
        PatientRepositoryInterface $patientRepositoryInterface,
        GetPatientMedicalDocumentsUseCase $getPatientMedicalDocumentsUseCase,
        UpdateMedicalDocumentUseCase $updateMedicalDocumentUseCase
    ): void {
        $this->updatePatientUseCase = $updatePatientUseCase;

        $this->patientRepositoryInterface = $patientRepositoryInterface;

        $this->getPatientMedicalDocumentsUseCase = $getPatientMedicalDocumentsUseCase;

        $this->updateMedicalDocumentUseCase = $updateMedicalDocumentUseCase;
    }

    public function mount(string $id): void
    {
        $this->patient_id = (int) $id;

        $patient = Patient::findOrFail($this->patient_id);
        $this->authorize('update', $patient);

        $patient = $this->patientRepositoryInterface->find(
            $this->patient_id
        );

        $this->patient_number = $patient->patient_number;

        $this->name = $patient->name;

        $this->phone = $patient->phone;

        $this->email = $patient->email ?? '';

        $this->gender = $patient->gender;

        $this->date_of_birth = $patient->date_of_birth->format('Y-m-d');

        $this->national_id = $patient->national_id;

        $this->address = $patient->address ?? '';

        $this->is_active = $patient->is_active;
    }

    protected function rules(): array
    {
        return [
            'patient_number' => [
                'required',
                'string',
                'max:100',
                'unique:patients,patient_number,' . $this->patient_id,
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'gender' => [
                'required',
                'string',
                'max:20',
            ],

            'date_of_birth' => [
                'required',
                'date',
            ],

            'national_id' => [
                'required',
                'string',
                'max:50',
                'unique:patients,national_id,' . $this->patient_id,
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'boolean',
            ],
        ];
    }

    protected function documentRules(int $mediaId): array
    {
        return [
            "documentFiles.$mediaId" => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png',
            ],
        ];
    }

    #[Computed]
    public function medicalDocuments()
    {
        return $this->getPatientMedicalDocumentsUseCase->execute(
            $this->patient_id
        );
    }

    public function update()
    {
        $patient = Patient::findOrFail($this->patient_id);
        $this->authorize('update', $patient);

        $validation = $this->validate(
            $this->rules()
        );

        try {
            $patientEntity = $this->patientRepositoryInterface->find(
                $this->patient_id
            );

            $dto = PatientDTO::fromArray($validation);

            $this->updatePatientUseCase->execute(
                $dto,
                $patientEntity
            );

            session()->flash(
                'success',
                'Patient updated successfully.'
            );

            return $this->redirectRoute(
                'patients.show',
                ['id' => $this->patient_id]
            );
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function updateMedicalDocument(int $mediaId): void
    {
        $this->validate(
            $this->documentRules($mediaId)
        );

        try {
            $uploadedFile = $this->documentFiles[$mediaId];

            $this->updateMedicalDocumentUseCase->execute(
                patientId: $this->patient_id,
                mediaId: $mediaId,
                uploadedFile: $uploadedFile
            );

            unset($this->documentFiles[$mediaId]);

            unset($this->medicalDocuments);

            session()->flash(
                'success',
                'Medical document updated successfully.'
            );
        } catch (\Throwable $exception) {
            $this->handleException($exception);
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
                    <a href="{{ route('dashboard') }}" wire:navigate class="transition hover:text-blue-600">
                        Dashboard
                    </a>
                    <span>/</span>
                    <a href="{{ route('patients.index') }}" wire:navigate class="transition hover:text-blue-600">
                        Patients
                    </a>
                    <span>/</span>
                    <a href="{{ route('patients.show', ['id' => $patient_id]) }}" wire:navigate class="transition hover:text-blue-600">
                        Details
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-600">Edit</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4 11.5-11.5z" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                            Edit Patient
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Update patient information and medical documents.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('patients.show', ['id' => $patient_id]) }}"
                wire:navigate
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7" />
                </svg>

                Back to Patient
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-red-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                </svg>
                Please review the highlighted fields.
            </div>
        </div>
        @endif

        <form wire:submit="update" class="space-y-7">

            {{-- Patient Information --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm8-3v6m3-3h-6" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Patient Information
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Update personal and contact information.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 inline-flex items-center rounded-lg bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-500">
                        Patient #{{ $patient_id }}
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-5 p-6 sm:grid-cols-2 sm:p-8">

                    {{-- Patient Number --}}
                    <div>
                        <label for="patient_number" class="mb-2 block text-sm font-semibold text-slate-700">
                            Patient Number <span class="text-red-500">*</span>
                        </label>

                        <input id="patient_number"
                            type="text"
                            wire:model="patient_number"
                            placeholder="Enter patient number"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('patient_number')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input id="name"
                            type="text"
                            wire:model="name"
                            placeholder="Enter full name"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('name')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Phone Number <span class="text-red-500">*</span>
                        </label>

                        <input id="phone"
                            type="text"
                            wire:model="phone"
                            placeholder="Enter phone number"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('phone')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email Address
                        </label>

                        <input id="email"
                            type="email"
                            wire:model="email"
                            placeholder="Enter email address"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label for="gender" class="mb-2 block text-sm font-semibold text-slate-700">
                            Gender <span class="text-red-500">*</span>
                        </label>

                        <select id="gender"
                            wire:model="gender"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>

                        @error('gender')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date Of Birth --}}
                    <div>
                        <label for="date_of_birth" class="mb-2 block text-sm font-semibold text-slate-700">
                            Date of Birth <span class="text-red-500">*</span>
                        </label>

                        <input id="date_of_birth"
                            type="date"
                            wire:model="date_of_birth"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('date_of_birth')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- National ID --}}
                    <div>
                        <label for="national_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            National ID <span class="text-red-500">*</span>
                        </label>

                        <input id="national_id"
                            type="text"
                            wire:model="national_id"
                            placeholder="Enter national ID"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('national_id')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Address
                        </label>

                        <input id="address"
                            type="text"
                            wire:model="address"
                            placeholder="Enter patient address"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('address')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Active Status --}}
                    <div class="sm:col-span-2">
                        <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50/50 p-5 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <p class="text-sm font-bold text-slate-800">
                                    Patient Status
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Enable or disable this patient account.
                                </p>
                            </div>

                            <label class="inline-flex cursor-pointer items-center gap-3">
                                <span class="text-sm font-semibold text-slate-600">
                                    {{ $is_active ? 'Active' : 'Inactive' }}
                                </span>

                                <input type="checkbox"
                                    wire:model="is_active"
                                    class="peer sr-only">

                                <span class="relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus:ring-4 peer-focus:ring-blue-500/20 after:absolute after:left-1 after:top-1 after:h-4 after:w-4 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:after:translate-x-5"></span>
                            </label>
                        </div>

                        @error('is_active')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Save Actions --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-end sm:px-8">

                <a href="{{ route('patients.show', ['id' => $patient_id]) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="update"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">

                    <svg wire:loading.remove wire:target="update"
                        class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>

                    <svg wire:loading wire:target="update"
                        class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                    </svg>

                    <span wire:loading.remove wire:target="update">
                        Save Changes
                    </span>

                    <span wire:loading wire:target="update">
                        Saving...
                    </span>
                </button>

            </div>

        </form>

        {{-- Medical Documents --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Medical Documents
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Replace existing documents without affecting other files.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 p-6 sm:p-8">

                @forelse ($this->medicalDocuments as $document)

                <div wire:key="medical-document-{{ $document->id }}"
                    class="rounded-xl border border-slate-200 p-5 transition hover:border-blue-200">

                    {{-- Current Document --}}
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex min-w-0 items-center gap-3">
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

                        <a href="{{ route('patients.documents.view', [
                                'patient' => $patient_id,
                                'media' => $document->id,
                            ]) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>

                            View Current
                        </a>
                    </div>

                    {{-- Replace Document --}}
                    <div class="mt-5 border-t border-slate-100 pt-5">

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Replace Document
                        </label>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start">

                            <div class="min-w-0 flex-1">
                                <input
                                    type="file"
                                    wire:model="documentFiles.{{ $document->id }}"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

                                <div class="mt-2">
                                    <div wire:loading wire:target="documentFiles.{{ $document->id }}"
                                        class="text-xs font-medium text-blue-600">
                                        Uploading file...
                                    </div>

                                    @error('documentFiles.' . $document->id)
                                    <p class="text-xs font-medium text-red-600">
                                        {{ $message }}
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <button
                                type="button"
                                wire:click="updateMedicalDocument({{ $document->id }})"
                                wire:loading.attr="disabled"
                                wire:target="updateMedicalDocument({{ $document->id }})"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">

                                <span wire:loading.remove wire:target="updateMedicalDocument({{ $document->id }})">
                                    Replace File
                                </span>

                                <span wire:loading wire:target="updateMedicalDocument({{ $document->id }})">
                                    Updating...
                                </span>
                            </button>

                        </div>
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

                    <h3 class="mt-4 font-bold text-slate-700">
                        No Medical Documents
                    </h3>

                    <p class="mt-1 text-sm text-slate-400">
                        No medical documents have been uploaded for this patient.
                    </p>
                </div>

                @endforelse

            </div>
        </section>

    </div>
</div>