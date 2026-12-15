<?php

declare(strict_types=1);

return [
    IbisPanel\Providers\ActivityLogServiceProvider::class,
    IbisPanel\Providers\ActionServiceProvider::class,
    IbisPanel\Providers\AppServiceProvider::class,
    IbisPanel\Providers\AuthServiceProvider::class,
    IbisPanel\Providers\BackupsServiceProvider::class,
    IbisPanel\Providers\BladeServiceProvider::class,
    IbisPanel\Providers\EventServiceProvider::class,
    IbisPanel\Providers\HashidsServiceProvider::class,
    IbisPanel\Providers\ViewComposerServiceProvider::class,
    // Last so extensions register against a fully-bound core container.
    IbisPanel\Providers\ExtensionServiceProvider::class,
];
