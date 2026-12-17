<?php

namespace App\Domains\DoctorProfile\UseCases\DoctorProfile;

use App\Domains\DoctorProfile\DTOs\DoctorProfile\DoctorProfileDTO;
use App\Domains\DoctorProfile\Repositories\Contracts\DoctorProfile\DoctorProfileRepositoryInterface;

class CreateDoctorProfileUseCase
{
    public function __construct(
        protected DoctorProfileRepositoryInterface $repository
    ) {}

    public function execute(DoctorProfileDTO $dto): DoctorProfileDTO
    {
        // TODO: implement business logic
        $this->repository;

        return $dto;
    }
}