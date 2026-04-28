<?php

namespace App\Providers;

use App\Models\Cupboard;
use App\Models\BorrowRecord;
use App\Models\Item;
use App\Models\Place;
use App\Models\User;
use App\Observers\BorrowRecordObserver;
use App\Observers\CupboardObserver;
use App\Observers\ItemObserver;
use App\Observers\PlaceObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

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
        Item::observe(app(ItemObserver::class));
        BorrowRecord::observe(app(BorrowRecordObserver::class));
        User::observe(app(UserObserver::class));
        Place::observe(app(PlaceObserver::class));
        Cupboard::observe(app(CupboardObserver::class));
    }
}
