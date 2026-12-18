<nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">

        <div class="flex h-18 min-h-[72px] items-center justify-between gap-6">

            {{-- Logo --}}
            <a href="{{ auth()->user()->can('view-dashboard') ? route('dashboard') : route('profile') }}"
                wire:navigate
                class="flex shrink-0 items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/20">
                    <i class="fa-solid fa-hospital text-lg"></i>
                </div>

                <div class="hidden sm:block">
                    <p class="text-lg font-extrabold tracking-tight text-slate-900">HMS</p>
                    <p class="-mt-0.5 text-[10px] font-medium tracking-wide text-slate-500">
                        Hospital Management
                    </p>
                </div>
            </a>

            {{-- Main Navigation --}}
            <div class="hidden flex-1 items-center justify-center gap-1 lg:flex">

                {{-- Dashboard --}}
                @can('view-dashboard')
                <a href="{{ route('dashboard') }}"
                    wire:navigate
                    class="rounded-lg px-3 py-2 text-sm font-semibold transition
                       {{ request()->routeIs('dashboard')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <i class="fa-solid fa-house mr-1.5"></i>
                    Dashboard
                </a>
                @endcan

                {{-- Management --}}
                @canany(['view-departments', 'view-appointments', 'view-employees'])
                <div class="group relative">
                    <button type="button"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        <i class="fa-solid fa-building"></i>
                        Management
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div class="invisible absolute left-0 top-full z-50 mt-2 w-56 translate-y-1 rounded-xl border border-slate-200 bg-white p-2 opacity-0 shadow-xl transition-all group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">

                        @can('view-departments')
                        <a href="{{ route('departments.list') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-sitemap w-4"></i>
                            Departments
                        </a>
                        @endcan

                        @can('view-employees')
                        <a href="{{ route('employees.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-users w-4"></i>
                            Employees
                        </a>
                        @endcan

                        @can('view-appointments')
                        <a href="{{ route('appointments.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-calendar-check w-4"></i>
                            Appointments
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany

                {{-- Clinical --}}
                @canany(['view-patients', 'view-medical-records', 'view-prescriptions'])
                <div class="group relative">
                    <button type="button"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        <i class="fa-solid fa-heart-pulse"></i>
                        Clinical
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div class="invisible absolute left-0 top-full z-50 mt-2 w-56 translate-y-1 rounded-xl border border-slate-200 bg-white p-2 opacity-0 shadow-xl transition-all group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">

                        @can('view-patients')
                        <a href="{{ route('patients.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-user-injured w-4"></i>
                            Patients
                        </a>
                        @endcan

                        @can('view-medical-records')
                        <a href="{{ route('medical-records.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-file-medical w-4"></i>
                            Medical Records
                        </a>
                        @endcan

                        @can('view-prescriptions')
                        <a href="{{ route('prescriptions.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-prescription w-4"></i>
                            Prescriptions
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany

                {{-- Pharmacy --}}
                @can('view-medicines')
                <a href="{{ route('medicines.index') }}" wire:navigate
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-pills mr-1.5"></i>
                    Pharmacy
                </a>
                @endcan

                {{-- Billing --}}
                @can('view-invoices')
                <a href="{{ route('invoices.index') }}" wire:navigate
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-file-invoice-dollar mr-1.5"></i>
                    Billing
                </a>
                @endcan

                {{-- Administration --}}
                @canany(['view-users', 'view-roles', 'view-permissions'])
                <div class="group relative">
                    <button type="button"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        <i class="fa-solid fa-shield-halved"></i>
                        Administration
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div class="invisible absolute right-0 top-full z-50 mt-2 w-56 translate-y-1 rounded-xl border border-slate-200 bg-white p-2 opacity-0 shadow-xl transition-all group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">

                        @can('view-users')
                        <a href="{{ route('users.index') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-users w-4"></i>
                            Users
                        </a>
                        @endcan

                        @can('view-roles')
                        <a href="{{ route('roles.list') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-user-tag w-4"></i>
                            Roles
                        </a>
                        @endcan

                        @can('view-permissions')
                        <a href="{{ route('permissions.list') }}" wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            <i class="fa-solid fa-key w-4"></i>
                            Permissions
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany

            </div>

            {{-- User Profile Dropdown --}}
            @auth
            <div class="group relative shrink-0">

                <button type="button"
                    class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-1.5 pr-3 transition hover:border-blue-200 hover:bg-slate-50">

                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>

                    <span class="hidden text-left sm:block">
                        <span class="block max-w-32 truncate text-xs font-bold text-slate-800">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="block text-[10px] text-slate-500">
                            My Account
                        </span>
                    </span>

                    <i class="fa-solid fa-chevron-down ml-1 text-[10px] text-slate-400"></i>
                </button>

                <div class="invisible absolute right-0 top-full z-50 mt-2 w-64 translate-y-1 rounded-xl border border-slate-200 bg-white p-2 opacity-0 shadow-xl transition-all group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">

                    <div class="border-b border-slate-100 px-3 py-3">
                        <p class="truncate text-sm font-bold text-slate-800">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="truncate text-xs text-slate-500">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div class="py-2">
                        <a href="{{ route('profile') }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                               {{ request()->routeIs('profile') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-regular fa-user w-4"></i>
                            My Profile
                        </a>
                    </div>

                    <div class="border-t border-slate-100 pt-2">
                        <livewire:components.layouts.logout />
                    </div>
                </div>
            </div>
            @endauth

        </div>

        {{-- Mobile Navigation --}}
        <div class="flex gap-2 overflow-x-auto border-t border-slate-100 py-2 lg:hidden">

            @can('view-dashboard')
            <a href="{{ route('dashboard') }}" wire:navigate
                class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                Dashboard
            </a>
            @endcan

            @can('view-departments')
            <a href="{{ route('departments.list') }}" wire:navigate
                class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                Departments
            </a>
            @endcan

            @can('view-employees')
            <a href="{{ route('employees.index') }}" wire:navigate
                class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                Employees
            </a>
            @endcan

            @can('view-appointments')
            <a href="{{ route('appointments.index') }}" wire:navigate
                class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                Appointments
            </a>
            @endcan

            @can('view-patients')
            <a href="{{ route('patients.index') }}" wire:navigate
                class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                Patients
            </a>
            @endcan
        </div>

    </div>
</nav>