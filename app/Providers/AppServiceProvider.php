<?php

namespace App\Providers;

use App\Clients\MobileProxy;
use Clickadilla\LaravelSocialProvider\Clients\SocialProviderClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton(SocialProviderClient::class, function () {
            return (new SocialProviderClient(config('services.social_provider.endpoint')))
                ->setToken(config('services.social_provider.token'));
        });

        $this->app->singleton(MobileProxy::class, function () {
            return new MobileProxy(
                config('services.mobile_proxy.endpoint'),
                config('services.mobile_proxy.token')
            );
        });
    }
}
