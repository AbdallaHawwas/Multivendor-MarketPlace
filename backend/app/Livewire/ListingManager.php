<?php

namespace App\Livewire;

use App\Actions\Listing\BumpListingAction;
use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Repositories\Contracts\ListingRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('My Listings')]
class ListingManager extends Component
{
    public $listings;

    public function renew(int $listingId, ListingRepositoryInterface $listings): void
    {
        $listing = $listings->findById($listingId);
        $this->authorizeListing($listing);

        $listings->update($listing, [
            'status' => ListingStatus::Active,
            'expires_at' => now()->addDays(30),
        ]);

        $this->refreshListings($listings);
        session()->flash('success', 'Listing renewed for 30 days.');
    }

    public function bump(int $listingId, BumpListingAction $bump, ListingRepositoryInterface $listings): void
    {
        $listing = $listings->findById($listingId);
        $this->authorizeListing($listing);

        $bump->execute($listing, Auth::id());

        $this->refreshListings($listings);
        session()->flash('success', 'Listing bumped to the top.');
    }

    public function markSold(int $listingId, ListingRepositoryInterface $listings): void
    {
        $listing = $listings->findById($listingId);
        $this->authorizeListing($listing);

        $listings->update($listing, ['status' => ListingStatus::Sold]);

        $this->refreshListings($listings);
        session()->flash('success', 'Listing marked as sold.');
    }

    public function promote(int $listingId): void
    {
        $this->redirect(route('app.promote', ['listing' => $listingId]), navigate: true);
    }

    protected function authorizeListing(?Listing $listing): void
    {
        if (! $listing || $listing->user_id !== Auth::id()) {
            abort(403);
        }
    }

    protected function refreshListings(ListingRepositoryInterface $listings): void
    {
        $this->listings = $listings->getByUser(Auth::id());
    }

    public function mount(ListingRepositoryInterface $listings): void
    {
        $this->refreshListings($listings);
    }

    protected function layoutData(): array
    {
        return ['header' => 'My Listings'];
    }

    public function render(ListingRepositoryInterface $listings)
    {
        if ($this->listings === null) {
            $this->refreshListings($listings);
        }

        return view('livewire.listing-manager');
    }
}
