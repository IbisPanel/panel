<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use IbisPanel\Services\Activity\ActivityLogTargetableService;
use Illuminate\Support\Facades\Facade;

/**
 * @mixin ActivityLogTargetableService
 */
class LogTarget extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogTargetableService::class;
    }
}
