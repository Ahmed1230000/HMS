<?php

namespace App\Domains\Employee\UseCases\Employee;

use App\Common\ValueObjectSystem\EmailVO;
use App\Common\ValueObjectSystem\PasswordVO;
use App\Domains\DoctorProfile\Repositories\Contracts\DoctorProfile\DoctorProfileRepositoryInterface;
use App\Domains\Employee\DTOs\Employee\EmployeeDTO;
use App\Domains\Employee\Entities\Employee\EmployeeEntity;
use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;
use App\Domains\Employee\Services\Employee\EmployeeDataGenerator;
use App\Domains\Employee\Services\Employee\EmployeeHierarchyService;
use App\Domains\User\Entities\User\UserEntity;
use App\Domains\User\Repositories\Contracts\User\UserRepositoryInterface;
use App\Infrastructure\QueryBuilder\JobPositions\JobPositionsQuery;
use Illuminate\Support\Facades\DB;

class CreateEmployeeUseCase
{
    public function __construct(
        protected EmployeeRepositoryInterface $employeeRepository,
        protected UserRepositoryInterface $userRepository,
        protected EmployeeDataGenerator $employeeDataGenerator,
        protected JobPositionsQuery $jobPositionsQuery,
        protected DoctorProfileRepositoryInterface $doctorProfileRepositoryInterface,
        protected EmployeeHierarchyService $employeeHierarchyService,
    ) {}

    public function execute(EmployeeDTO $dto): EmployeeEntity
    {
        return DB::transaction(function () use ($dto) {
            $this->employeeHierarchyService->validateHierarchy(
                $dto->job_position_id,
                $dto->parent_id
            );

            $isDoctor = $this->jobPositionsQuery->isDoctor(
                $dto->job_position_id
            );

            if ($isDoctor && empty($dto->doctor_profile)) {
                throw new \InvalidArgumentException(
                    'Doctor profile data is required.'
                );
            }

            $user = $this->createUser($dto);

            $employee = $this->createEmployeeEntity(
                $dto,
                $user->id
            );

            $employee = $this->employeeRepository->create($employee);

            if ($isDoctor) {
                $this->createDoctor($employee->id, $dto);
            }

            return $employee;
        });
    }

    private function createDoctor(
        int $employeeId,
        EmployeeDTO $dto,
    ): void {
        $this->doctorProfileRepositoryInterface->save(
            employeeId: $employeeId,
            data: $dto->doctor_profile,
        );
    }

    private function createUser(EmployeeDTO $dto): UserEntity
    {
        $email = $this->generateHospitalEmail($dto->name);

        $password = $this->generatePassword();

        $user = UserEntity::create(
            name: $dto->name,
            email: $email,
            password: $password,
        );

        return $this->userRepository->create($user);
    }

    private function generateHospitalEmail(string $name): EmailVO
    {
        return EmailVO::from(
            $this->employeeDataGenerator->generateEmail($name)
        );
    }

    private function generatePassword(): PasswordVO
    {
        return PasswordVO::hash(
            $this->employeeDataGenerator->generatePassword()
        );
    }

    private function createEmployeeEntity(
        EmployeeDTO $dto,
        int $userId
    ): EmployeeEntity {

        $employeeNumber = $this->employeeDataGenerator
            ->generateEmployeeNumber($userId);

        return EmployeeEntity::create(
            user_id: $userId,
            department_id: $dto->department_id,
            job_position_id: $dto->job_position_id,
            parent_id: $dto->parent_id,
            employee_number: $employeeNumber,
            name: $dto->name,
            phone: $dto->phone,
            email: EmailVO::from($dto->personal_email)->value(),
            gender: $dto->gender,
            date_of_birth: $dto->date_of_birth,
            national_id: $dto->national_id,
            address: $dto->address,
            hire_date: $dto->hire_date,
            job_title: $dto->job_title,
            is_active: $dto->is_active,
            created_by: auth()->id(),
        );
    }
}
