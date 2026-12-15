<?php

declare(strict_types=1);

namespace IbisPanel\Providers;

use IbisPanel\Contracts\Extensions\HashidsInterface;
use IbisPanel\Extensions\Hashids;
use Illuminate\Config\Repository;
use Illuminate\Support\ServiceProvider;

class HashidsServiceProvider extends ServiceProvider
{
    /**
     * Register the ability to use Hashids.
     */
    public function register(): void
    {
        $this->app->singleton(function (): HashidsInterface {
            $config = $this->app->make(Repository::class);

            return new Hashids(
                $config->string('hashids.salt', ''),
                $config->integer('hashids.length'),
                $config->string('hashids.alphabet', 'abcdefghijkmlnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890')
            );
        });

        $this->app->alias(HashidsInterface::class, 'hashids');
    }
}
