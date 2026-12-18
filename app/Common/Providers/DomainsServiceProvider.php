<?php

namespace App\Common\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class DomainsServiceProvider  extends ServiceProvider
{
    public function register()
    {
        $this->app->register(\App\Domains\DoctorProfile\Providers\DoctorProfileDomainServiceProvider::class);
        $this->app->register(\App\Domains\Dashboard\Providers\DashboardDomainServiceProvider::class);
        $this->app->register(\App\Domains\Payment\Providers\PaymentDomainServiceProvider::class);
        $this->app->register(\App\Domains\Invoice\Providers\InvoiceDomainServiceProvider::class);
        $this->app->register(\App\Domains\Request\Providers\RequestDomainServiceProvider::class);
        $this->app->register(\App\Domains\Pharmacy\Providers\PharmacyDomainServiceProvider::class);
        $this->app->register(\App\Domains\Prescription\Providers\PrescriptionDomainServiceProvider::class);
        $this->app->register(\App\Domains\MedicalRecord\Providers\MedicalRecordDomainServiceProvider::class);
        $this->app->register(\App\Domains\Appointment\Providers\AppointmentDomainServiceProvider::class);
        $this->app->register(\App\Domains\Patient\Providers\PatientDomainServiceProvider::class);
        $this->app->register(\App\Domains\Employee\Providers\EmployeeDomainServiceProvider::class);
        $this->app->register(\App\Domains\Department\Providers\DepartmentDomainServiceProvider::class);
        $this->app->register(\App\Domains\Authorization\Providers\AuthorizationDomainServiceProvider::class);
        $this->app->register(\App\Domains\Identity\Providers\IdentityDomainServiceProvider::class);
        $this->app->register(\App\Domains\User\Providers\UserDomainServiceProvider::class);
        $this->app->register(\App\Providers\DomainBindingsServiceProvider::class);
        $this->app->register(\App\Domains\Profile\Providers\ProfileDomainServiceProvider::class);
    }

    public function boot() {}
}
