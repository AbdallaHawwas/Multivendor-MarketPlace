<div class="mx-auto max-w-md">
    <h2 class="text-2xl font-bold text-slate-900">Create account</h2>
    <form wire:submit="register" class="mt-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700">Name</label>
            <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Phone</label>
            <input type="text" wire:model="phone" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" wire:model="password" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Confirm password</label>
            <input type="password" wire:model="password_confirmation" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm" required>
        </div>
        <x-button type="submit" class="w-full">Register</x-button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
        Already have an account? <a href="{{ route('app.login') }}" class="text-indigo-600 hover:underline">Sign in</a>
    </p>
</div>
