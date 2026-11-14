<?php

namespace App\Providers;

use App\Contracts\Payment\PaymentServiceInterface;
use App\Contracts\Search\SearchServiceInterface;
use App\Payment\Adapters\MercadoPagoPaymentAdapter;
use App\Search\Adapters\NullSearchAdapter;
use App\Search\Adapters\TypesenseSearchAdapter;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $searchDriver = config('scout.driver', 'typesense');

        $this->app->bind(SearchServiceInterface::class, match ($searchDriver) {
            'typesense' => TypesenseSearchAdapter::class,
            'null' => NullSearchAdapter::class,
            default => TypesenseSearchAdapter::class,
        });

        $this->app->bind(PaymentServiceInterface::class, MercadoPagoPaymentAdapter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });
    }
}
