<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\Listing;
use App\Observers\ListingObserver;
use App\Policies\ConversationPolicy;
use App\Policies\ListingPolicy;
use App\Repositories\Contracts\BannerAdRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\SubscriptionPlanRepositoryInterface;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\FavoriteRepositoryInterface;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\LocationRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\ReportRepositoryInterface;
use App\Repositories\Contracts\SavedSearchRepositoryInterface;
use App\Repositories\Contracts\SearchRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Repositories\Eloquent\BannerAdRepository;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\SubscriptionPlanRepository;
use App\Repositories\Eloquent\ConversationRepository;
use App\Repositories\Eloquent\FavoriteRepository;
use App\Repositories\Eloquent\ListingRepository;
use App\Repositories\Eloquent\LocationRepository;
use App\Repositories\Eloquent\MeilisearchRepository;
use App\Repositories\Eloquent\PaymentRepository;
use App\Repositories\Eloquent\ReportRepository;
use App\Repositories\Eloquent\SavedSearchRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\VendorRepository;
use App\Services\NotificationService;
use App\Strategies\Notifications\DatabaseChannel;
use App\Strategies\Notifications\EmailChannel;
use App\Strategies\Notifications\NotificationChannelInterface;
use App\Strategies\Notifications\PushChannel;
use App\Strategies\Payments\PaymentGatewayInterface;
use App\Strategies\Payments\PaymobGateway;
use App\Strategies\Payments\StripeGateway;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ListingRepositoryInterface::class, ListingRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(BannerAdRepositoryInterface::class, BannerAdRepository::class);
        $this->app->bind(SubscriptionPlanRepositoryInterface::class, SubscriptionPlanRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(VendorRepositoryInterface::class, VendorRepository::class);
        $this->app->bind(ConversationRepositoryInterface::class, ConversationRepository::class);
        $this->app->bind(FavoriteRepositoryInterface::class, FavoriteRepository::class);
        $this->app->bind(SavedSearchRepositoryInterface::class, SavedSearchRepository::class);
        $this->app->bind(ReportRepositoryInterface::class, ReportRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(LocationRepositoryInterface::class, LocationRepository::class);
        $this->app->bind(SearchRepositoryInterface::class, MeilisearchRepository::class);

        $this->app->bind(PaymentGatewayInterface::class, function () {
            return match (config('services.payment.gateway', 'stripe')) {
                'paymob' => new PaymobGateway,
                default => new StripeGateway,
            };
        });

        $this->app->singleton(NotificationService::class, function ($app) {
            $channels = new Collection([
                $app->make(DatabaseChannel::class),
                $app->make(EmailChannel::class),
                $app->make(PushChannel::class),
            ]);

            return new NotificationService($channels);
        });
    }

    public function boot(): void
    {
        Listing::observe(ListingObserver::class);

        Gate::policy(Listing::class, ListingPolicy::class);
        Gate::policy(Conversation::class, ConversationPolicy::class);

        Event::listen(
            \App\Events\ListingApproved::class,
            \App\Listeners\SendListingApprovedNotification::class,
        );

        Event::listen(
            \App\Events\MessageSent::class,
            \App\Listeners\SendMessageNotification::class,
        );
    }
}
