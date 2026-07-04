<?php

namespace App\Livewire;

use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Vendor Dashboard')]
class VendorDashboard extends Component
{
    protected function layoutData(): array
    {
        return ['header' => 'Vendor Dashboard'];
    }

    public function render(
        VendorRepositoryInterface $vendors,
        ListingRepositoryInterface $listings,
    ) {
        $vendor = $vendors->findByUserId(Auth::id());

        return view('livewire.vendor-dashboard', [
            'vendor' => $vendor,
            'listingsCount' => $vendor
                ? $listings->countByVendor($vendor->id)
                : 0,
        ]);
    }
}
