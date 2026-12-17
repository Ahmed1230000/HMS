<?php

use App\Common\Exceptions\HandlesLivewireExceptions;
use App\Domains\Identity\DTOs\Register\RegisterDTO;
use App\Domains\Identity\UseCases\RegisterUseCase\RegisterUseCase;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.dashboard')] #[Title('Create User')] class extends Component
{
    use HandlesLivewireExceptions;

    public string $name = '';
    public string $email = '';
    public string $password = '';

    protected RegisterUseCase $registerUseCase;

    public function boot(RegisterUseCase $registerUseCase): void
    {
        $this->registerUseCase = $registerUseCase;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function create()
    {
        $this->authorize('create', User::class);

        $data = $this->validate();

        try {
            $dto = RegisterDTO::from($data);

            $this->registerUseCase->execute($dto);

            session()->flash('success', 'User created successfully.');

            return $this->redirectRoute('users.index');
        } catch (\Throwable $exception) {
            $this->handleException($exception);
        }
    }
};
?>

<div class="mx-auto max-w-5xl space-y-8">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-3 flex items-center gap-2 text-sm text-slate-400">
                <span>Authentication</span>
                <span>/</span>
                <a href="{{ route('users.index') }}" wire:navigate class="transition hover:text-blue-600">
                    Users
                </a>
                <span>/</span>
                <span class="text-slate-600">Create</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10V3m-4 4h8M9 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Create User
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Create a new account for accessing the system.
                    </p>
                </div>
            </div>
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

    {{-- General Error --}}
    @error('general')
    <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        {{ $message }}
    </div>
    @enderror

    <form wire:submit="create" class="space-y-6">

        {{-- Account Information --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10V3m-4 4h8M9 11a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-semibold text-slate-900">Account Information</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Enter the basic information for the new account.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                {{-- Name --}}
                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        wire:model="name"
                        autocomplete="name"
                        placeholder="Enter user's full name"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('name') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">

                    @error('name')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                        Email Address <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="email"
                        type="email"
                        wire:model="email"
                        autocomplete="email"
                        placeholder="example@hospital.com"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('email') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">

                    @error('email')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                        Password <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="password"
                        type="password"
                        wire:model="password"
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">

                    @error('password')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Information Note --}}
        <div class="flex gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="text-sm font-semibold text-blue-900">Account information</p>
                <p class="mt-1 text-sm text-blue-700">
                    Make sure the email address is correct. It will be used to identify the user's account.
                </p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('users.index') }}" wire:navigate
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="create"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">
                <svg wire:loading.remove wire:target="create" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" />
                </svg>

                <svg wire:loading wire:target="create" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                </svg>

                <span wire:loading.remove wire:target="create">Create User</span>
                <span wire:loading wire:target="create">Creating...</span>
            </button>
        </div>

    </form>
</div>