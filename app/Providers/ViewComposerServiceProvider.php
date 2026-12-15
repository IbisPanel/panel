<?php

declare(strict_types=1);

namespace IbisPanel\Providers;

use IbisPanel\Http\ViewComposers\AssetComposer;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function boot(): void
    {
        $this->app->make(Factory::class)->composer('*', AssetComposer::class);
    }
}
