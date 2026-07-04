<div class="mx-auto max-w-md">
    <h2 class="text-2xl font-bold text-slate-900">Sign in</h2>
    <form wire:submit="login" class="mt-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" wire:model="password" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model="remember" class="rounded border-slate-300">
            Remember me
        </label>
        <x-button type="submit" class="w-full">Sign in</x-button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
        No account? <a href="{{ route('app.register') }}" class="text-indigo-600 hover:underline">Register</a>
    </p>
</div>
