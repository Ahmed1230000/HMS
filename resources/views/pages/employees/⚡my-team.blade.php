<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use App\Domains\Employee\UseCases\ListMyTeamUseCase\ListMyTeamUseCase;

new #[Layout('layouts.dashboard')] #[Title('My Team')] class extends Component
{
    use WithPagination;

    #[Computed]
    public function team()
    {
        $user = auth()->user();

        $isSuperAdmin = $user->hasRole('super_admin');

        $managerId = $isSuperAdmin
            ? null
            : $user->employee?->id;

        abort_if(!$isSuperAdmin && !$managerId, 404);

        return app(ListMyTeamUseCase::class)
            ->execute($managerId, 10);
    }
};
?>

<div class="min-h-screen bg-slate-50/70">
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('profile') }}" class="hover:text-blue-600">
                        Profile
                    </a>

                    <span>/</span>

                    <span class="font-medium text-slate-700">My Team</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    My Team
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    View employees under your organizational hierarchy.
                </p>
            </div>

            {{-- Total Members --}}
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <div class="flex size-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M17 20h5v-2a4 4 0 00-5.2-3.8M17 20H7m10 0v-2c0-.7-.2-1.4-.6-2M7 20H2v-2a4 4 0 015.2-3.8M7 20v-2c0-.7.2-1.4.6-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">
                        Total Members
                    </p>

                    <p class="text-xl font-bold text-slate-900">
                        {{ $this->team->total() }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Team Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">
                        Team Members
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        All employees under your organizational hierarchy.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    {{ $this->team->total() }} Employees
                </span>
            </div>

            @if ($this->team->isNotEmpty())

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Employee
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Position
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Department
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Contact
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($this->team as $member)

                        <tr wire:key="team-member-{{ $member->id }}"
                            class="transition hover:bg-slate-50">

                            {{-- Employee --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $member->name }}
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            {{ $member->employeeNumber }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Position --}}
                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ $member->jobTitle ?? $member->jobPositionName ?? '—' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $member->jobPositionLevel ?? '—' }}
                                </p>
                            </td>

                            {{-- Department --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                {{ $member->departmentName ?? '—' }}
                            </td>

                            {{-- Contact --}}
                            <td class="px-5 py-4">
                                <p class="text-sm text-slate-700">
                                    {{ $member->userEmail ?? '—' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $member->phone ?? '—' }}
                                </p>
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($member->isActive)

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>

                                @else

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    <span class="size-1.5 rounded-full bg-slate-400"></span>
                                    Inactive
                                </span>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $this->team->links() }}
            </div>

            @else

            {{-- Empty State --}}
            <div class="px-6 py-16 text-center">

                <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M17 20h5v-2a4 4 0 00-5.2-3.8M17 20H7m10 0v-2c0-.7-.2-1.4-.6-2M7 20H2v-2a4 4 0 015.2-3.8M7 20v-2c0-.7.2-1.4.6-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>

                <h3 class="mt-4 text-base font-semibold text-slate-900">
                    No team members found
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    There are currently no employees under your hierarchy.
                </p>

            </div>

            @endif

        </div>

    </div>
</div>