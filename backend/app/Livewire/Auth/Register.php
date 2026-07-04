<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Enums\UserType;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Create account')]
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(UserRepositoryInterface $users): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $users->create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
            'role' => UserRole::User,
            'type' => UserType::Individual,
        ]);

        Auth::login($user);

        session()->regenerate();

        $this->redirect(route('app.dashboard'), navigate: true);
    }

    protected function layoutData(): array
    {
        return ['header' => 'Register'];
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
