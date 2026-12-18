<?php

namespace App\Domains\Profile\UseCases\Profile;

use App\Domains\Profile\DTOs\Profile\ProfileDTO;
use App\Domains\Profile\Repositories\Contracts\Profile\ProfileRepositoryInterface;

class UpdateProfileUseCase
{
    public function __construct(
        protected ProfileRepositoryInterface $repository
    ) {}

    public function execute(ProfileDTO $dto): ProfileDTO
    {
        // TODO: implement business logic
        $this->repository;

        return $dto;
    }
}