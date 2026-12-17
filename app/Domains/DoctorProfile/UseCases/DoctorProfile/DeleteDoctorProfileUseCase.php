<?php

namespace App\Domains\DoctorProfile\UseCases\DoctorProfile;

use App\Domains\DoctorProfile\DTOs\DoctorProfile\DoctorProfileDTO;
use App\Domains\DoctorProfile\Repositories\Contracts\DoctorProfile\DoctorProfileRepositoryInterface;

class DeleteDoctorProfileUseCase
{
    public function __construct(
        protected DoctorProfileRepositoryInterface $repository
    ) {}

    public function execute(int $id)
    {
        // TODO: implement business logic
        $this->repository;

    }
}