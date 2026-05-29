<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Socialite\KeycloakProvider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;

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
    public function boot()
    {
        Socialite::extend('keycloak', function ($app) {
            $config = $app['config']['services.keycloak'];
            return new KeycloakProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect'],
                $config['base_url'],
                $config['realm']
            );
        });

        Http::globalOptions([
            'proxy' => '',      // ← string kosong, bukan array
            'verify' => false,
        ]);
    }
}
