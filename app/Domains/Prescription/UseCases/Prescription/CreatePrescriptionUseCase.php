<?php

namespace App\Domains\Prescription\UseCases\Prescription;

use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;
use App\Domains\Prescription\DTOs\Prescription\PrescriptionDTO;
use App\Domains\Prescription\Entities\Prescription\PrescriptionEntity;
use App\Domains\Prescription\Repositories\Contracts\Prescription\PrescriptionRepositoryInterface;
use DomainException;

class CreatePrescriptionUseCase
{
    public function __construct(
        protected PrescriptionRepositoryInterface $repository,
        protected EmployeeRepositoryInterface $employeeRepositoryInterface,
    ) {}

    public function execute(PrescriptionDTO $dto): PrescriptionEntity
    {
        $doctor = $this->employeeRepositoryInterface
            ->findByDoctor($dto->doctor_id);

        if (!$doctor) {
            throw new DomainException(
                'Cannot create prescription because the assigned doctor is no longer available. Please review the appointment.'
            );
        }

        $existingPrescription = $this->repository
            ->findActiveByAppointment($dto->appointment_id);

        if ($existingPrescription) {
            return $existingPrescription;
        }

        $prescription = PrescriptionEntity::create([
            'patient_id'     => $dto->patient_id,
            'doctor_id'      => $dto->doctor_id,
            'appointment_id' => $dto->appointment_id,
            'created_by'     => auth()->id(),
        ]);

        return $this->repository->create($prescription);
    }
}
