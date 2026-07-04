<?php

namespace App\Livewire;

use App\Services\UserDashboardService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public array $stats = [];

    public function mount(UserDashboardService $dashboard): void
    {
        $this->stats = $dashboard->statsForUser(Auth::id());
    }

    protected function layoutData(): array
    {
        return ['header' => 'Dashboard'];
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
