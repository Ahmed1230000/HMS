<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Domains\Profile\UseCases\GetProfileUseCase\GetProfileUseCase;

new #[Layout('layouts.dashboard')]
#[Title('My Profile')]
class extends Component
{
    public array $profile = [];

    public function mount(GetProfileUseCase $useCase): void
    {
        $profile = $useCase->execute(auth()->id());

        abort_if(!$profile, 404);

        $this->profile = $profile->toArray();
    }
};
?>

<div class="space-y-8">

    {{-- Page Heading --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-blue-600">
                <i class="fa-solid fa-house"></i>
                <span>Workspace</span>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-500">My Profile</span>
            </div>

            <h1 class="text-3xl font-black tracking-tight text-slate-900">
                My Profile
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Your personal workspace and account overview.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
            </span>
            <span class="text-xs font-bold text-emerald-700">Account Active</span>
        </div>
    </div>

    {{-- Main Profile Hero --}}
    <section class="relative overflow-hidden rounded-3xl bg-slate-950 shadow-xl">

        <div class="absolute inset-0 bg-gradient-to-br from-blue-950 via-slate-900 to-indigo-950"></div>

        <div class="absolute -right-20 -top-40 h-96 w-96 rounded-full border border-white/10"></div>
        <div class="absolute -right-10 -top-28 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-48 left-1/3 h-80 w-80 rounded-full bg-blue-600/20 blur-3xl"></div>

        <div class="relative p-7 sm:p-10">

            <div class="flex flex-col gap-7 md:flex-row md:items-center">

                {{-- Avatar --}}
                <div class="flex h-28 w-28 shrink-0 items-center justify-center rounded-3xl border border-white/20 bg-gradient-to-br from-blue-500 to-indigo-600 text-4xl font-black text-white shadow-2xl shadow-blue-950/50">
                    {{ strtoupper(substr($profile['name'], 0, 1)) }}
                </div>

                {{-- Identity --}}
                <div class="min-w-0 flex-1">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-blue-300">
                        Welcome to your workspace
                    </p>

                    <h2 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        {{ $profile['name'] }}
                    </h2>

                    <p class="mt-2 break-all text-sm text-slate-300">
                        {{ $profile['loginEmail'] }}
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @forelse($profile['roles'] as $role)
                        <span class="rounded-lg border border-blue-300/20 bg-blue-400/10 px-3 py-1.5 text-xs font-bold capitalize text-blue-200">
                            <i class="fa-solid fa-shield-halved mr-1.5"></i>
                            {{ str_replace('_', ' ', $role) }}
                        </span>
                        @empty
                        <span class="rounded-lg bg-white/10 px-3 py-1.5 text-xs text-white">
                            No role assigned
                        </span>
                        @endforelse

                        @if($profile['employeeId'])
                        <span class="rounded-lg border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-semibold text-slate-200">
                            {{ $profile['employeeNumber'] ?? 'Employee' }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Account Verification --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm md:min-w-52">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Account Security
                    </p>

                    <div class="mt-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $profile['emailVerifiedAt'] ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">
                            <i class="fa-solid {{ $profile['emailVerifiedAt'] ? 'fa-shield-check' : 'fa-shield-halved' }} text-lg"></i>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-white">
                                {{ $profile['emailVerifiedAt'] ? 'Verified' : 'Pending' }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                Email verification
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Hero Bottom --}}
            <div class="mt-9 grid grid-cols-1 gap-4 border-t border-white/10 pt-6 sm:grid-cols-3">

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Account ID
                    </p>
                    <p class="mt-1.5 text-sm font-bold text-white">
                        #{{ $profile['userId'] }}
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Account Created
                    </p>
                    <p class="mt-1.5 text-sm font-bold text-white">
                        {{ $profile['accountCreatedAt'] ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Account Type
                    </p>
                    <p class="mt-1.5 text-sm font-bold capitalize text-white">
                        {{ $profile['employeeId'] ? 'Employee Account' : 'System Account' }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Account Details --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Account Information --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-user-lock text-lg"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">Account Information</h3>
                        <p class="mt-1 text-xs text-slate-500">Your registered system account</p>
                    </div>
                </div>

                <span class="rounded-lg bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                    Account
                </span>
            </div>

            <div class="grid grid-cols-1 gap-7 p-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold text-slate-400">Full Name</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">{{ $profile['name'] }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Login Email</p>
                    <p class="mt-2 break-all text-sm font-bold text-slate-800">{{ $profile['loginEmail'] }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Email Verification</p>
                    <p class="mt-2 text-sm font-bold {{ $profile['emailVerifiedAt'] ? 'text-emerald-600' : 'text-amber-600' }}">
                        <i class="fa-solid {{ $profile['emailVerifiedAt'] ? 'fa-circle-check' : 'fa-clock' }} mr-1"></i>
                        {{ $profile['emailVerifiedAt'] ? 'Verified' : 'Not Verified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Registered At</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $profile['accountCreatedAt'] ?? '—' }}
                    </p>
                </div>

            </div>
        </section>

        {{-- Roles --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900">Access Roles</h3>
                    <p class="mt-1 text-xs text-slate-500">Assigned system roles</p>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                @forelse($profile['roles'] as $role)
                <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold capitalize text-slate-800">
                            {{ str_replace('_', ' ', $role) }}
                        </p>
                        <p class="text-[10px] text-slate-400">Assigned role</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500">No roles assigned.</p>
                @endforelse
            </div>

        </section>
    </div>

    {{-- Employee Details --}}
    @if($profile['employeeId'])

    <div class="flex items-center gap-3 pt-2">
        <div class="h-8 w-1 rounded-full bg-blue-600"></div>
        <div>
            <h2 class="text-xl font-black text-slate-900">Employment Profile</h2>
            <p class="mt-1 text-xs text-slate-500">Your organization and employment information</p>
        </div>
    </div>

    {{-- Employee Information --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <i class="fa-solid fa-id-card text-lg"></i>
            </div>

            <div>
                <h3 class="font-bold text-slate-900">Personal & Employment Details</h3>
                <p class="mt-1 text-xs text-slate-500">Information registered in employee records</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-7 p-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach([
            'Employee Name' => $profile['employeeName'],
            'Employee Number' => $profile['employeeNumber'],
            'Personal Email' => $profile['employeeEmail'],
            'Phone Number' => $profile['phone'],
            'Gender' => $profile['gender'],
            'Date of Birth' => $profile['dateOfBirth'],
            'National ID' => $profile['nationalId'],
            'Address' => $profile['address'],
            'Hire Date' => $profile['hireDate'],
            'Job Title' => $profile['jobTitle'],
            ] as $label => $value)

            <div class="min-w-0">
                <p class="text-xs font-semibold text-slate-400">{{ $label }}</p>
                <p class="mt-2 break-words text-sm font-bold text-slate-800">
                    {{ $value ?: '—' }}
                </p>
            </div>

            @endforeach

            <div>
                <p class="text-xs font-semibold text-slate-400">Employment Status</p>
                <span class="mt-2 inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-bold {{ $profile['isActive'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                    <span class="h-2 w-2 rounded-full {{ $profile['isActive'] ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                    {{ $profile['isActive'] ? 'Active' : 'Inactive' }}
                </span>
            </div>

        </div>
    </section>

    {{-- Department & Job Position --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-building text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900">Department</h3>
                    <p class="mt-1 text-xs text-slate-500">Organizational assignment</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Department Name</p>
                    <p class="mt-2 text-base font-bold text-slate-800">
                        {{ $profile['departmentName'] ?? 'Not Assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Department Code</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $profile['departmentCode'] ?? '—' }}
                    </p>
                </div>
            </div>

        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i class="fa-solid fa-briefcase text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900">Job Position</h3>
                    <p class="mt-1 text-xs text-slate-500">Organizational position</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Position Name</p>
                    <p class="mt-2 text-base font-bold text-slate-800">
                        {{ $profile['jobPositionName'] ?? 'Not Assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Position Code</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $profile['jobPositionCode'] ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400">Position Level</p>
                    <p class="mt-2 text-sm font-bold capitalize text-slate-800">
                        {{ $profile['jobPositionLevel'] ?? '—' }}
                    </p>
                </div>
            </div>

        </section>
    </div>

    {{-- Doctor Profile --}}
    @if($profile['doctorSpecialization'] || $profile['licenseNumber'] || $profile['doctorBio'])

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                <i class="fa-solid fa-user-doctor text-lg"></i>
            </div>

            <div>
                <h3 class="font-bold text-slate-900">Medical Professional Profile</h3>
                <p class="mt-1 text-xs text-slate-500">Professional medical credentials</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-7 p-6 md:grid-cols-2">

            <div>
                <p class="text-xs font-semibold text-slate-400">Specialization</p>
                <p class="mt-2 text-sm font-bold text-slate-800">
                    {{ $profile['doctorSpecialization'] ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-400">License Number</p>
                <p class="mt-2 text-sm font-bold text-slate-800">
                    {{ $profile['licenseNumber'] ?? '—' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-slate-400">Professional Biography</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">
                    {{ $profile['doctorBio'] ?? 'No biography available.' }}
                </p>
            </div>

        </div>
    </section>

    @endif

    @else

    {{-- System Account without Employee Record --}}
    <section class="rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 to-indigo-50 p-6">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                <i class="fa-solid fa-user-shield text-lg"></i>
            </div>

            <div>
                <h3 class="font-bold text-slate-900">System Administrator Account</h3>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    This account is managed as a system account and is not linked to an employee record.
                    Employment and department information are therefore not applicable.
                </p>
            </div>
        </div>
    </section>

    @endif

    {{-- My Team - Employees --}}
    @if($profile['employeeId'] && auth()->user()->can('view-team'))

    <a href="{{ route('employee.my-team') }}"
        class="group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-blue-300 hover:shadow-md">

        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i class="fa-solid fa-people-group text-xl"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900 group-hover:text-blue-600">
                        My Team
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        View all employees under your organizational hierarchy.
                    </p>
                </div>
            </div>

            <i class="fa-solid fa-arrow-right text-slate-400"></i>
        </div>
    </a>

    @endif


    {{-- Organization Tree - Super Admin --}}
    @if(auth()->user()->hasRole('super_admin'))

    <a href="{{ route('employee.organization-tree') }}"
        class="group block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-violet-300 hover:shadow-md">

        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <i class="fa-solid fa-sitemap text-xl"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900 group-hover:text-violet-600">
                        Organization Tree
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        View the complete organizational hierarchy.
                    </p>
                </div>
            </div>

            <i class="fa-solid fa-arrow-right text-slate-400"></i>
        </div>
    </a>

    @endif

    {{-- Footer --}}
    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-5 py-4 text-xs text-slate-500">
        <i class="fa-solid fa-circle-info text-blue-600"></i>
        Profile information is retrieved from your account and its associated records.
    </div>

</div>