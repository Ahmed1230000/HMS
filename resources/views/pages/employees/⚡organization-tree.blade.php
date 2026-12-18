<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;

use App\Domains\Employee\UseCases\GetOrganizationTreeUseCase\GetOrganizationTreeUseCase;

new #[Layout('layouts.dashboard')]
#[Title('Organization Tree')]
class extends Component
{
    #[Computed]
    public function organization(): array
    {
        abort_unless(
            auth()->user()->hasRole('super_admin'),
            403
        );

        $organization = app(GetOrganizationTreeUseCase::class)->execute();

        return [
            'totalEmployees' => $organization->totalEmployees,

            'roots' => array_map(
                fn($node) => $this->nodeToArray($node),
                $organization->roots
            ),
        ];
    }

    private function nodeToArray($node): array
    {
        return [
            'id' => $node->id,
            'parentId' => $node->parentId,
            'name' => $node->name,
            'employeeNumber' => $node->employeeNumber,
            'jobTitle' => $node->jobTitle,
            'phone' => $node->phone,
            'isActive' => $node->isActive,
            'userEmail' => $node->userEmail,
            'departmentName' => $node->departmentName,
            'jobPositionName' => $node->jobPositionName,
            'jobPositionLevel' => $node->jobPositionLevel,

            'children' => array_map(
                fn($child) => $this->nodeToArray($child),
                $node->children
            ),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Organization Tree
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            View the complete organizational hierarchy.
        </p>
    </div>

    {{-- Statistics --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Employees</div>

        <div class="text-3xl font-bold text-slate-800 mt-2">
            {{ $this->organization['totalEmployees'] }}
        </div>
    </div>

    {{-- Organization Tree --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-slate-800 mb-6">
            Organizational Hierarchy
        </h2>

        @if (count($this->organization['roots']))

        <div class="space-y-6">

            @foreach ($this->organization['roots'] as $root)

            <x-employee.organization-tree-node :node="$root" />

            @endforeach

        </div>

        @else

        <div class="text-center py-12 text-slate-500">
            No employees found.
        </div>

        @endif

    </div>

</div>