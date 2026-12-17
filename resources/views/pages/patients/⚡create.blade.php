<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\Patient\DTOs\Patient\PatientDTO;
use App\Domains\Patient\UseCases\Patient\CreatePatientUseCase;
use App\Domains\Patient\UseCases\AddMedicalDocumentUseCase\AddMedicalDocumentUseCase;
use App\Models\Patient;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.dashboard')] #[Title('Patient')] class extends Component
{
    use FlashMessageException;
    use WithFileUploads;

    protected CreatePatientUseCase $createPatientUseCase;

    protected AddMedicalDocumentUseCase $addMedicalDocumentUseCase;

    public string $patient_number = '';

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $gender = '';

    public string $date_of_birth = '';

    public string $national_id = '';

    public string $address = '';

    public bool $is_active = true;

    public array $documents = [];

    public function boot(
        CreatePatientUseCase $createPatientUseCase,
        AddMedicalDocumentUseCase $addMedicalDocumentUseCase
    ): void {
        $this->createPatientUseCase = $createPatientUseCase;

        $this->addMedicalDocumentUseCase = $addMedicalDocumentUseCase;
    }

    public function mount()
    {
        $this->authorize('create', Patient::class);
    }

    protected function rules(): array
    {
        return [
            'patient_number' => [
                'required',
                'string',
                'max:100',
                'unique:patients,patient_number',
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
                'unique:patients,national_id',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'boolean',
            ],

            'documents' => [
                'nullable',
                'array',
            ],

            'documents.*' => [
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png',
            ],
        ];
    }

    public function create()
    {
        $this->authorize('create', Patient::class);

        $validation = $this->validate(
            $this->rules()
        );

        try {
            $patient = $this->createPatientUseCase->execute(
                PatientDTO::fromArray($validation)
            );


            foreach ($this->documents as $document) {
                $this->addMedicalDocumentUseCase->execute(
                    patientId: $patient->id,
                    uploadedFile: $document,
                    creatorId: auth()->id(),
                );
            }
            session()->flash(
                'success',
                'Patient created successfully.'
            );

            return redirect()->route(
                'patients.index'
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
                    <span class="font-medium text-slate-600">Create</span>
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
                            Create Patient
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Register a new patient in the hospital system.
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

        {{-- Validation Errors --}}
        @if ($errors->any())
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
            </svg>
            <span class="font-medium">
                Please review the highlighted fields.
            </span>
        </div>
        @endif

        <form wire:submit="create" class="space-y-7">

            {{-- Patient Information --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Patient Information
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Enter the patient's personal and contact information.
                            </p>
                        </div>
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
                            placeholder="e.g. PAT-001"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        @error('patient_number')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Full Name --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input id="name"
                            type="text"
                            wire:model="name"
                            placeholder="Enter patient's full name"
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
                            placeholder="e.g. 01012345678"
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
                            placeholder="patient@example.com"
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
                                Upload medical reports and supporting documents.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-6">

                        <div class="mb-4">
                            <p class="text-sm font-semibold text-slate-800">
                                Upload Patient Documents
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Optional. Supported formats: PDF, JPG, JPEG and PNG. Maximum size: 10 MB per file.
                            </p>
                        </div>

                        <input
                            type="file"
                            wire:model="documents"
                            multiple
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

                        <div wire:loading wire:target="documents"
                            class="mt-3 text-xs font-medium text-blue-600">
                            Uploading files...
                        </div>

                        @error('documents')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror

                        @error('documents.*')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($documents)
                        <div class="mt-5 space-y-2">

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Selected Files ({{ count($documents) }})
                            </p>

                            @foreach ($documents as $document)
                            <div wire:key="new-document-{{ $loop->index }}"
                                class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <span class="break-all text-sm font-medium text-slate-700">
                                        {{ $document->getClientOriginalName() }}
                                    </span>
                                </div>

                                <span class="shrink-0 text-xs text-slate-400">
                                    {{ number_format($document->getSize() / 1024, 1) }} KB
                                </span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                    </div>
                </div>
            </section>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-end sm:px-8">

                <a href="{{ route('patients.index') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="create,documents"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">

                    <svg wire:loading.remove wire:target="create"
                        class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>

                    <svg wire:loading wire:target="create"
                        class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                    </svg>

                    <span wire:loading.remove wire:target="create">
                        Create Patient
                    </span>

                    <span wire:loading wire:target="create">
                        Creating...
                    </span>
                </button>

            </div>

        </form>
    </div>
</div>