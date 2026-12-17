<?php

use App\Common\Traits\FlashMessageException;
use App\Domains\MedicalRecord\DTOs\MedicalRecord\MedicalRecordDTO;
use App\Domains\MedicalRecord\DTOs\MedicalRecord\ShowMedicalRecordDTO;
use App\Domains\MedicalRecord\UseCases\ShowMedicalRecordUseCase\ShowMedicalRecordUseCase;
use App\Domains\MedicalRecord\UseCases\MedicalRecord\UpdateMedicalRecordUseCase;
use App\Models\MedicalRecord;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Medical Record')] class extends Component
{
    use FlashMessageException;

    protected ShowMedicalRecordUseCase $showMedicalRecordUseCase;

    protected UpdateMedicalRecordUseCase $updateMedicalRecordUseCase;

    public MedicalRecord $record;

    public int $medical_record_id;

    public ?int $patient_id = null;

    public string $chief_complaint = '';

    public string $diagnosis = '';

    public string $clinical_notes = '';

    public string $treatment_plan = '';

    public function boot(
        ShowMedicalRecordUseCase $showMedicalRecordUseCase,
        UpdateMedicalRecordUseCase $updateMedicalRecordUseCase
    ): void {
        $this->showMedicalRecordUseCase = $showMedicalRecordUseCase;

        $this->updateMedicalRecordUseCase = $updateMedicalRecordUseCase;
    }

    public function mount(string $id): void
    {
        $this->medical_record_id = (int) $id;

        $this->record = MedicalRecord::query()
            ->findOrFail($this->medical_record_id);

        $this->authorize('update', $this->record);

        $medicalRecord = $this->showMedicalRecordUseCase->execute(
            $this->medical_record_id
        );

        $this->patient_id = $medicalRecord->patient_id;
        $this->chief_complaint = $medicalRecord->chief_complaint ?? '';
        $this->diagnosis = $medicalRecord->diagnosis ?? '';
        $this->clinical_notes = $medicalRecord->clinical_notes ?? '';
        $this->treatment_plan = $medicalRecord->treatment_plan ?? '';
    }

    protected function rules(): array
    {
        return [
            'chief_complaint' => [
                'nullable',
                'string',
            ],

            'diagnosis' => [
                'nullable',
                'string',
            ],

            'clinical_notes' => [
                'nullable',
                'string',
            ],

            'treatment_plan' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function update()
    {
        $this->authorize('update', $this->record);

        $validated = $this->validate($this->rules());

        try {
            $dto = MedicalRecordDTO::fromArray([
                'patient_id' => $this->patient_id,
                'chief_complaint' => $validated['chief_complaint'],
                'diagnosis' => $validated['diagnosis'],
                'clinical_notes' => $validated['clinical_notes'],
                'treatment_plan' => $validated['treatment_plan'],
            ]);

            $this->updateMedicalRecordUseCase->execute(
                $this->medical_record_id,
                $dto
            );

            session()->flash('success', 'Medical record updated successfully.');

            return redirect()->route(
                'medical-records.show',
                ['id' => $this->medical_record_id]
            );
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }
};
?>
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('medical-records.index') }}" wire:navigate class="hover:text-blue-600">
                    Medical Records
                </a>
                <span>/</span>
                <a href="{{ route('medical-records.show', ['id' => $medical_record_id]) }}"
                    wire:navigate class="hover:text-blue-600">
                    Record #{{ $medical_record_id }}
                </a>
                <span>/</span>
                <span class="font-medium text-slate-700">Edit</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Update Medical Record
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Update the patient's clinical documentation.
            </p>
        </div>

        <a href="{{ route('medical-records.show', ['id' => $medical_record_id]) }}"
            wire:navigate
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            Cancel
        </a>
    </div>

    {{-- Patient Summary --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center gap-4 p-6">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 5h6m-3-3v6" />
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Patient Information
                </p>
                <p class="mt-1 font-bold text-slate-900">
                    Patient #{{ $patient_id }}
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Patient linked to medical record #{{ $medical_record_id }}
                </p>
            </div>

            <span class="hidden rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 sm:inline-flex">
                Linked Patient
            </span>
        </div>
    </div>

    {{-- Form --}}
    <form wire:submit="update" class="space-y-6">

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 12h6m-6 4h6M9 4h6l4 4v12H5V4h4z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900">Clinical Information</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Review and update the clinical details below.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 p-6">

                {{-- Chief Complaint --}}
                <div>
                    <label for="chief_complaint" class="mb-2 block text-sm font-semibold text-slate-700">
                        Chief Complaint
                    </label>
                    <textarea id="chief_complaint"
                        wire:model="chief_complaint"
                        rows="3"
                        placeholder="Describe the patient's main complaint..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                    @error('chief_complaint')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Diagnosis --}}
                <div>
                    <label for="diagnosis" class="mb-2 block text-sm font-semibold text-slate-700">
                        Diagnosis
                    </label>
                    <textarea id="diagnosis"
                        wire:model="diagnosis"
                        rows="3"
                        placeholder="Enter the patient's diagnosis..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                    @error('diagnosis')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Clinical Notes --}}
                <div>
                    <label for="clinical_notes" class="mb-2 block text-sm font-semibold text-slate-700">
                        Clinical Notes
                    </label>
                    <textarea id="clinical_notes"
                        wire:model="clinical_notes"
                        rows="5"
                        placeholder="Add examination findings and clinical observations..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                    @error('clinical_notes')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Treatment Plan --}}
                <div>
                    <label for="treatment_plan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Treatment Plan
                    </label>
                    <textarea id="treatment_plan"
                        wire:model="treatment_plan"
                        rows="5"
                        placeholder="Describe the recommended treatment plan..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                    @error('treatment_plan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs leading-5 text-slate-500">
                Make sure the clinical information is accurate before saving.
            </p>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="{{ route('medical-records.show', ['id' => $medical_record_id]) }}"
                    wire:navigate
                    class="inline-flex justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Cancel
                </a>

                <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="update"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">

                    <span wire:loading.remove wire:target="update">
                        Save Changes
                    </span>

                    <span wire:loading wire:target="update">
                        Saving Changes...
                    </span>
                </button>
            </div>
        </div>

    </form>
</div>