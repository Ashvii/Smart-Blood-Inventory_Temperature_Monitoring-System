<?php

namespace App\Providers;

use App\Events\CriticalTemperatureDetected;
use App\Listeners\SendCriticalTemperatureNotification;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use App\Observers\BloodBagObserver;
use App\Policies\BloodBagPolicy;
use App\Policies\RefrigeratorPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        JsonResource::withoutWrapping();

        BloodBag::observe(BloodBagObserver::class);

        Gate::policy(BloodBag::class, BloodBagPolicy::class);
        Gate::policy(Refrigerator::class, RefrigeratorPolicy::class);

        Event::listen(
            CriticalTemperatureDetected::class,
            SendCriticalTemperatureNotification::class,
        );
    }
}
