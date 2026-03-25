<?php

namespace CarlosBelchior\Escavador;

use Illuminate\Support\ServiceProvider;

class EscavadorServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/escavador.php', 'escavador'
        );

        $this->app->singleton('escavador', function ($app) {
            return new Escavador(config('escavador'));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/escavador.php' => config_path('escavador.php'),
            ], 'escavador-config');
        }
    }
}
