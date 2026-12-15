<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use Illuminate\Support\Facades\Facade;
use IbisPanel\Services\Activity\ActivityLogService;

class Activity extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogService::class;
    }
}
