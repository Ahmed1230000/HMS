<?php

namespace App\Domains\Employee\UseCases\Employee;

use App\Common\ValueObjectSystem\EmailVO;
use App\Common\ValueObjectSystem\PasswordVO;
use App\Domains\Department\Repositories\Contracts\Department\DepartmentRepositoryInterface;
use App\Domains\Employee\DTOs\Employee\EmployeeDTO;
use App\Domains\Employee\Entities\Employee\EmployeeEntity;
use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;
use App\Domains\User\Entities\User\UserEntity;
use App\Domains\User\Repositories\Contracts\User\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateEmployeeUseCase
{
    public function __construct(
        protected EmployeeRepositoryInterface $repository,
        protected DepartmentRepositoryInterface $departmentRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function execute(EmployeeDTO $dto): EmployeeEntity
    {
        return DB::transaction(function () use ($dto) {

            $email = EmailVO::from($dto->email);

            $password = PasswordVO::from($dto->password);

            $user =  UserEntity::create(
                name: $dto->name,
                email: $email,
                password: $password
            );

            $createdUser = $this->userRepository->create($user);

            $employeeEntity = EmployeeEntity::create(
                user_id: $createdUser->id,
                department_id: $dto->department_id,
                job_position_id: $dto->job_position_id,
                parent_id: $dto->parent_id,
                employee_number: $dto->employee_number,
                name: $dto->name,
                phone: $dto->phone,
                email: $dto->personal_email,
                gender: $dto->gender,
                date_of_birth: $dto->date_of_birth,
                national_id: $dto->national_id,
                address: $dto->address,
                hire_date: $dto->hire_date,
                job_title: $dto->job_title,
                is_active: $dto->is_active,
                created_by: auth()->id(),
            );



            return $this->repository->create($employeeEntity);
        });
    }
}
