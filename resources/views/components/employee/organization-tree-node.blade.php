@props(['node'])

<div
    x-data="{ expanded: true }"
    class="relative">
    <div class="flex items-start gap-3">

        {{-- Expand / Collapse --}}
        @if (count($node['children']))
        <button
            type="button"
            @click="expanded = !expanded"
            class="mt-3 flex h-7 w-7 shrink-0 items-center justify-center
                       rounded-lg border border-slate-200 text-slate-600
                       hover:bg-slate-100 transition"
            :aria-expanded="expanded">
            <svg
                class="h-4 w-4 transition-transform duration-200"
                :class="{ 'rotate-90': expanded }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="m9 18 6-6-6-6" />
            </svg>
        </button>
        @else
        <div class="w-7 shrink-0"></div>
        @endif

        {{-- Employee Card --}}
        <div class="min-w-0 flex-1 rounded-xl border border-slate-200
                    bg-white p-4 transition hover:border-blue-300 hover:shadow-sm">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                rounded-full bg-blue-50 font-bold text-blue-700">
                        {{ strtoupper(substr($node['name'], 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <h3 class="font-semibold text-slate-800">
                            {{ $node['name'] }}
                        </h3>

                        <p class="text-sm text-slate-500">
                            {{ $node['jobTitle'] ?? $node['jobPositionName'] ?? 'No Position' }}
                        </p>
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-lg bg-slate-100 px-2.5 py-1
                                 text-xs font-medium text-slate-600">
                        {{ $node['employeeNumber'] }}
                    </span>

                    <span @class([ 'rounded-lg px-2.5 py-1 text-xs font-medium' , 'bg-green-50 text-green-700'=> $node['isActive'],
                        'bg-red-50 text-red-700' => ! $node['isActive'],
                        ])>
                        {{ $node['isActive'] ? 'Active' : 'Inactive' }}
                    </span>

                </div>

            </div>

            <div class="mt-3 grid grid-cols-1 gap-2 border-t border-slate-100
                        pt-3 text-sm text-slate-500 sm:grid-cols-2">

                <div>
                    <span class="font-medium text-slate-700">Department:</span>
                    {{ $node['departmentName'] ?? 'Hospital-wide' }}
                </div>

                <div>
                    <span class="font-medium text-slate-700">Email:</span>
                    {{ $node['userEmail'] ?? 'N/A' }}
                </div>

            </div>

            @if ($node['jobPositionLevel'])
            <div class="mt-2 text-xs text-slate-400">
                Level: {{ ucfirst($node['jobPositionLevel']) }}
            </div>
            @endif

        </div>

    </div>

    {{-- Children --}}
    @if (count($node['children']))

    <div
        x-show="expanded"
        x-collapse
        class="ml-10 mt-3 space-y-3 border-l-2 border-slate-200 pl-5">

        @foreach ($node['children'] as $child)

        <div class="relative">

            <div class="absolute -left-5 top-6 w-5 border-t-2 border-slate-200"></div>

            <x-employee.organization-tree-node :node="$child" />


        </div>

        @endforeach

    </div>

    @endif

</div>