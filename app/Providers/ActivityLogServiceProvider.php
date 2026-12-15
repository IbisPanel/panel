<?php

declare(strict_types=1);

namespace IbisPanel\Providers;

use Illuminate\Support\ServiceProvider;
use IbisPanel\Services\Activity\ActivityLogBatchService;
use IbisPanel\Services\Activity\ActivityLogTargetableService;

class ActivityLogServiceProvider extends ServiceProvider
{
    /**
     * Registers the necessary activity logger singletons scoped to the individual
     * request instances.
     */
    public function register(): void
    {
        $this->app->scoped(ActivityLogBatchService::class);
        $this->app->scoped(ActivityLogTargetableService::class);
    }
}
