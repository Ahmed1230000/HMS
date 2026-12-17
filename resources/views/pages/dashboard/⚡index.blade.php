<?php

use App\Domains\Dashboard\UseCases\GetDashboardStatsUseCase\GetDashboardStatsUseCase;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Dashboard')] class extends Component
{
    protected GetDashboardStatsUseCase $getDashboardStatsUseCase;

    public function boot(
        GetDashboardStatsUseCase $getDashboardStatsUseCase
    ): void {
        $this->getDashboardStatsUseCase = $getDashboardStatsUseCase;
    }

    #[Computed]
    public function stats(): array
    {
        return $this->getDashboardStatsUseCase->execute();
    }
};
?>


<div class="space-y-8">

    @can('view-dashboard')

    {{-- Hero Section --}}
    <section class="relative isolate overflow-hidden rounded-3xl bg-slate-950 px-6 py-8 shadow-xl sm:px-9 sm:py-10">

        {{-- Background Decorations --}}
        <div class="pointer-events-none absolute -right-20 -top-28 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="pointer-events-none absolute right-1/3 top-0 h-full w-px bg-white/5"></div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

            <div class="max-w-2xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3 py-1.5">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    <span class="text-xs font-semibold tracking-wide text-teal-300">
                        HOSPITAL MANAGEMENT SYSTEM
                    </span>
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Hospital Dashboard
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-slate-400 sm:text-base">
                    Welcome to your hospital overview. Monitor your staff, patients,
                    and appointments from one central dashboard.
                </p>
            </div>

            <div class="flex w-fit items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 backdrop-blur-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-400/10 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">System Operational</p>
                    <p class="mt-1 text-xs text-slate-400">Dashboard is available</p>
                </div>
            </div>

        </div>
    </section>

    {{-- Statistics Heading --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-800">
                Key Statistics
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                A quick snapshot of your hospital system.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 text-xs font-medium text-slate-400">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Cached for 5 minutes
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Users --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-blue-500/5 transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Users</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 tabular-nums">
                        {{ number_format($this->stats['users']) }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Registered system users</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-8.13a4 4 0 010 7.75" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Patients --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-cyan-500/5 transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Patients</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 tabular-nums">
                        {{ number_format($this->stats['patients']) }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Registered patients</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 transition group-hover:bg-cyan-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19a4 4 0 00-8 0m4-8a4 4 0 100-8 4 4 0 000 8zm8 8a4 4 0 00-4-4m2-4a3 3 0 100-6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Doctors --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-500/5 transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Doctors</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 tabular-nums">
                        {{ number_format($this->stats['doctors']) }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Active registered doctors</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5zm7-13v6m-3-3h6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Appointments --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-violet-500/5 transition duration-500 group-hover:scale-150"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Appointments</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 tabular-nums">
                        {{ number_format($this->stats['appointments']) }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Total appointments</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600 transition group-hover:bg-violet-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M4 11h16M5 21h14a1 1 0 001-1V7a1 1 0 00-1-1H5a1 1 0 00-1 1v13a1 1 0 001 1z" />
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Hospital Overview --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Hospital Overview
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Summary of registered records across your hospital.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-500">
                <span class="h-2 w-2 rounded-full bg-teal-500"></span>
                System Statistics
            </span>
        </div>

        <div class="grid grid-cols-1 divide-y divide-slate-100 sm:grid-cols-2 lg:grid-cols-4 lg:divide-x lg:divide-y-0">

            {{-- Users --}}
            <div class="flex items-center gap-4 p-6 transition hover:bg-slate-50">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-8.13a4 4 0 010 7.75" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Users</p>
                    <p class="mt-1 text-xl font-bold text-slate-900 tabular-nums">
                        {{ number_format($this->stats['users']) }}
                    </p>
                </div>
            </div>

            {{-- Patients --}}
            <div class="flex items-center gap-4 p-6 transition hover:bg-slate-50">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19a4 4 0 00-8 0m4-8a4 4 0 100-8 4 4 0 000 8zm8 8a4 4 0 00-4-4m2-4a3 3 0 100-6" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Patients</p>
                    <p class="mt-1 text-xl font-bold text-slate-900 tabular-nums">
                        {{ number_format($this->stats['patients']) }}
                    </p>
                </div>
            </div>

            {{-- Doctors --}}
            <div class="flex items-center gap-4 p-6 transition hover:bg-slate-50">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11a4 4 0 100-8 4 4 0 000 8zm-7 10a7 7 0 0114 0H5z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Doctors</p>
                    <p class="mt-1 text-xl font-bold text-slate-900 tabular-nums">
                        {{ number_format($this->stats['doctors']) }}
                    </p>
                </div>
            </div>

            {{-- Appointments --}}
            <div class="flex items-center gap-4 p-6 transition hover:bg-slate-50">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M4 11h16M5 21h14a1 1 0 001-1V7a1 1 0 00-1-1H5a1 1 0 00-1 1v13a1 1 0 001 1z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Appointments</p>
                    <p class="mt-1 text-xl font-bold text-slate-900 tabular-nums">
                        {{ number_format($this->stats['appointments']) }}
                    </p>
                </div>
            </div>

        </div>
    </section>

    @endcan

</div>