<?php

namespace App\Domains\User\UseCases\User;

use App\Domains\User\DTOs\User\UserDTO;
use App\Domains\User\Entities\User\UserEntity;
use App\Domains\User\Exceptions\User\UserExistsException;
use App\Domains\User\Repositories\Contracts\User\UserRepositoryInterface;

class CreateUserUseCase
{
    public function __construct(
        protected UserRepositoryInterface $repository
    ) {}

    public function execute(UserDTO $dto): UserEntity
    {
        // TODO: implement business logic
        $findUser = $this->repository->findByEmail($dto->email->value());
        if ($findUser) {
            throw new UserExistsException('User with email ' . $dto->email->value() . ' already exists.');
        }
        $user = UserEntity::create(
            name: $dto->name,
            email: $dto->email,
            password: $dto->password,
        );
        
        return $this->repository->create($user);
    }
}
