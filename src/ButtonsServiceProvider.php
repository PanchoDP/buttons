<?php

declare(strict_types=1);

namespace Panchodp\Buttons;

use Illuminate\Support\ServiceProvider;

final class ButtonsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        //
    }

    public function register(): void
    {

        $this->publishes([
            __DIR__.'/../resources/static/css/buttons.css' => public_path('vendor/buttons/css/buttons.css'),
            __DIR__.'/../resources/static/css/button-light-gray.css' => public_path('vendor/buttons/css/button-light-gray.css'),
            __DIR__.'/../resources/static/css/button-dark-gray.css' => public_path('vendor/buttons/css/button-dark-gray.css'),
            __DIR__.'/../resources/static/css/buttons-rounded-colors.css' => public_path('vendor/buttons/css/buttons-rounded-colors.css'),
            __DIR__.'/../resources/static/js/buttons.js' => public_path('vendor/buttons/js/buttons.js'),
        ], 'buttons');

    }
}
