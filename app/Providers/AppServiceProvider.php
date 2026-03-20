<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\View;
use App\View\Composers\MiniCartComposer;
use App\Models\Order;
use App\Models\TraderOrder;
use App\Models\Trader;
use App\Models\Product;
use App\Observers\OrderObserver;
use App\Observers\TraderOrderObserver;
use App\Observers\TraderObserver;
use App\Observers\ProductObserver;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap 5 for pagination
        Paginator::useBootstrapFive();

        // Register view composers
        View::composer('cart.mini-cart', MiniCartComposer::class);

        // Register observers for cache invalidation
        Order::observe(OrderObserver::class);
        TraderOrder::observe(TraderOrderObserver::class);
        Trader::observe(TraderObserver::class);
        Product::observe(ProductObserver::class);
    }
}
