<?php

namespace App\Domains\Employee\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\Employee;
use App\Domains\Employee\Policies\Employee\EmployeePolicy;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class EmployeeDomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Domains\Employee\Repositories\Contracts\Employee\EmployeeRepositoryInterface::class,
            \App\Domains\Employee\Repositories\Eloquent\Employee\EmployeeEloquentRepository::class
        );
        //
    }

    public function boot(): void
    {
        Gate::policy(Employee::class, EmployeePolicy::class);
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