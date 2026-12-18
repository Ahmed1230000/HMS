<x-layouts.app :title="$title ?? 'Dashboard'">

    @include('layouts.navbar')

    <div class="min-h-screen bg-slate-50">
        <main class="mx-auto min-h-screen max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">

            <x-notification />

            {{ $slot }}

        </main>
    </div>

    @include('layouts.footer')

</x-layouts.app>