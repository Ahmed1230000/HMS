<?php

use App\Domains\User\UseCases\ShowUserUseCase\ShowUserUseCase;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('User Profile')] class extends Component
{
    protected ShowUserUseCase $showUserUseCase;

    public int $id;

    public function boot(ShowUserUseCase $showUserUseCase): void
    {
        $this->showUserUseCase = $showUserUseCase;
    }

    public function mount(int $id): void
    {
        $this->id = $id;

        $this->authorize('view', $this->user);
    }

    #[Computed]
    public function user(): User
    {
        return $this->showUserUseCase->execute($this->id);
    }
};
?>

<div class="mx-auto max-w-5xl space-y-8">

    {{-- Breadcrumb --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-3 flex items-center gap-2 text-sm text-slate-400">
                <span>Authentication</span>
                <span>/</span>
                <a href="{{ route('users.index') }}" wire:navigate
                    class="transition hover:text-blue-600">
                    Users
                </a>
                <span>/</span>
                <span class="font-medium text-slate-600">Profile</span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                User Profile
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                View account information and manage user access.
            </p>
        </div>

        <a href="{{ route('users.index') }}" wire:navigate
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Users
        </a>
    </div>

    {{-- Profile Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Profile Header --}}
        <div class="relative border-b border-slate-100 bg-gradient-to-r from-blue-50 via-white to-indigo-50 px-6 py-8 sm:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                {{-- Avatar --}}
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-blue-600 text-3xl font-bold text-white shadow-lg shadow-blue-600/20">
                    {{ strtoupper(substr($this->user->name, 0, 1)) }}
                </div>

                {{-- User Info --}}
                <div class="min-w-0">
                    <h2 class="text-2xl font-bold text-slate-900">
                        {{ $this->user->name }}
                    </h2>

                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="break-all">{{ $this->user->email }}</span>
                    </div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-2 rounded-lg border border-blue-100 bg-white/80 px-3 py-1.5 text-xs font-semibold text-blue-700">
                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                            User Account
                        </span>
                    </div>
                </div>

                <div class="sm:ml-auto">
                    <span class="rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm ring-1 ring-slate-200">
                        #{{ $this->user->id }}
                    </span>
                </div>

            </div>
        </div>

        {{-- Account Details --}}
        <div class="p-6 sm:p-8">

            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-900">
                    Account Information
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Basic information associated with this user account.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                {{-- Full Name --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Full Name
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $this->user->name }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Email Address
                            </p>
                            <p class="mt-1 break-all font-semibold text-slate-800">
                                {{ $this->user->email }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- User ID --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                User ID
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                #{{ $this->user->id }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Created At --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Created At
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $this->user->created_at?->format('Y-m-d H:i') ?? '—' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Updated At --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 sm:col-span-2">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-200 text-slate-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Last Updated
                            </p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $this->user->updated_at?->format('Y-m-d H:i') ?? '—' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Account Actions --}}
        <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-6 sm:px-8">

            <div class="mb-5">
                <h3 class="text-base font-bold text-slate-900">
                    Account Management
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Manage security and access settings for this account.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">

                @can('manage-roles')
                <a href="{{ route('users.roles', $this->user->id) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10V3m-4 4h8" />
                    </svg>
                    Manage Roles
                </a>
                @endcan


                @can('viewTwoFactor',$this->user)
                <a href="{{ route('users.two-factor-authentication', $this->user->id) }}"
                    wire:navigate
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-5 py-3 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Two-Factor Authentication
                </a>
                @endcan

            </div>
        </div>

    </div>
</div>