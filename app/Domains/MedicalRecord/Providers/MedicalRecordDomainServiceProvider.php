<?php

namespace App\Domains\MedicalRecord\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\MedicalRecord;
use App\Domains\MedicalRecord\Policies\MedicalRecord\MedicalRecordPolicy;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class MedicalRecordDomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Domains\MedicalRecord\Repositories\Contracts\MedicalRecord\MedicalRecordRepositoryInterface::class,
            \App\Domains\MedicalRecord\Repositories\Eloquent\MedicalRecord\MedicalRecordEloquentRepository::class
        );
        //
    }

    public function boot(): void
    {
        Gate::policy(MedicalRecord::class, MedicalRecordPolicy::class);
        $this->loadRoutes();
        $this->loadMigrations();
    }


    protected function loadRoutes(): void
    {
        if (file_exists(__DIR__ . '/../Routes/api/api.php')) {
            Route::prefix('api')
                ->middleware('api')
                ->group(__DIR__ . '/../Routes/api/api.php');
        }

        if (file_exists(__DIR__ . '/../Routes/web/web.php')) {
            Route::middleware('web')
                ->group(__DIR__ . '/../Routes/web/web.php');
        }
    }

    protected function loadMigrations(): void
    {
        if (is_dir(__DIR__ . '/../Database/Migrations')) {
            $this->loadMigrationsFrom(
                __DIR__ . '/../Database/Migrations'
            );
        }
    }
}