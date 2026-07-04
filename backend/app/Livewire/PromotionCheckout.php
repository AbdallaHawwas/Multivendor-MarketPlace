<?php

namespace App\Livewire;

use App\Actions\Payment\ProcessPromotionPaymentAction;
use App\DTOs\PromotionData;
use App\Enums\PromotionType;
use App\Models\Listing;
use App\Services\ListingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Promote Listing')]
class PromotionCheckout extends Component
{
    public Listing $listing;

    public string $promotionType = 'featured';

    public function mount(Listing $listing, ListingService $listingService): void
    {
        $resolved = $listingService->find($listing->id) ?? $listing;

        if ($resolved->user_id !== Auth::id()) {
            abort(403);
        }

        $this->listing = $resolved;
    }

    public function checkout(ProcessPromotionPaymentAction $processPayment): void
    {
        $this->validate([
            'promotionType' => 'required|in:featured,bump,highlight',
        ]);

        $pricing = $this->pricingFor($this->promotionType);

        $result = $processPayment->execute(
            Auth::user(),
            $this->listing,
            new PromotionData(
                listingId: $this->listing->id,
                userId: Auth::id(),
                type: $this->promotionType,
                durationDays: $pricing['days'],
                amount: $pricing['amount'],
            ),
        );

        if ($result->success) {
            session()->flash('success', 'Promotion applied successfully.');
            $this->redirect(route('app.my-listings'), navigate: true);

            return;
        }

        if ($result->redirectUrl) {
            $this->redirect($result->redirectUrl);

            return;
        }

        session()->flash('error', $result->message ?? 'Payment failed.');
    }

    protected function pricingFor(string $type): array
    {
        return match ($type) {
            PromotionType::Bump->value => ['amount' => 9.99, 'days' => 1],
            PromotionType::Highlight->value => ['amount' => 29.99, 'days' => 7],
            default => ['amount' => 49.99, 'days' => 7],
        };
    }

    protected function layoutData(): array
    {
        return ['header' => 'Promote Listing'];
    }

    public function render()
    {
        $pricing = $this->pricingFor($this->promotionType);

        return view('livewire.promotion-checkout', [
            'pricing' => $pricing,
            'types' => PromotionType::cases(),
        ]);
    }
}
