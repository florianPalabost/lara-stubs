<?php

declare(strict_types=1);

namespace FlorianPalabost\LaraStubs;

use Illuminate\Support\ServiceProvider;

final class LaraStubsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../stubs' => $this->app->basePath('stubs'),
        ], 'lara-stubs');
    }
}
