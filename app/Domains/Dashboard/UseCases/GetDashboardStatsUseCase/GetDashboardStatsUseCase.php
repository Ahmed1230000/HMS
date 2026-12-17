<?php

namespace App\Domains\Dashboard\UseCases\GetDashboardStatsUseCase;

use App\Domains\Appointment\Repositories\Contracts\Appointment\AppointmentRepositoryInterface;
use App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface;
use App\Domains\Patient\Repositories\Contracts\Patient\PatientRepositoryInterface;
use App\Domains\User\Repositories\Contracts\User\UserRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class GetDashboardStatsUseCase
{
    public function __construct(
        private PatientRepositoryInterface $patientRepositoryInterface,
        private EmployeeRepositoryInterface $employeeRepositoryInterface,
        private AppointmentRepositoryInterface $appointmentRepositoryInterface,
        private UserRepositoryInterface $userRepositoryInterface,
    ) {}

    public function execute(): array
    {
        $cache = Cache::get('dashboard:stats');

        if ($cache !== null) {
            return $cache;
        }

        return Cache::lock('dashboard:stats', 10)->block(5, function () {
            $cache = Cache::get('dashboard:stats');

            if ($cache !== null) {
                return $cache;
            }

            $stats = [
                'users' => $this->userRepositoryInterface->count(),
                'patients' => $this->patientRepositoryInterface->count(),
                'doctors' => $this->employeeRepositoryInterface->getDoctorsCount(),
                'appointments' => $this->appointmentRepositoryInterface->count(),
            ];

            Cache::put('dashboard:stats', $stats, 300);

            return $stats;
        });
    }
}
