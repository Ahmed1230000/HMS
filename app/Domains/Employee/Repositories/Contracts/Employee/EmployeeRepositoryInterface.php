<?php

namespace App\Domains\Employee\Repositories\Contracts\Employee;

use App\Domains\Employee\DTOs\Employee\OrganizationTreeDTO;
use App\Domains\Employee\Entities\Employee\EmployeeEntity;

interface EmployeeRepositoryInterface
{
    /**
     * Implement Your Entity And Enjoy Develop
     * Define your contract.
     * The implementation depends on your business rules.
     */

    public function index();
    public function show(int $id);
    public function create(EmployeeEntity $employeeEntity): EmployeeEntity;
    public function update(EmployeeEntity $employeeEntity): EmployeeEntity;
    public function delete(int $id);
    public function find(int $id): EmployeeEntity;
    public function getJobPositions();
    public function getManagerEmployees();
    public function getAvailableManagersForUpdate(int $epmloyeeId);

    // Doctor

    public function findByDoctor(int $id): ?EmployeeEntity;
    public function getDoctors();
    public function getDoctorsCount();

    // get team

    public function getMyTeam(int $managerId);
    public function getOrganizationTree(): OrganizationTreeDTO;
}
