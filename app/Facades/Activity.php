<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use IbisPanel\Services\Activity\ActivityLogService;
use Illuminate\Support\Facades\Facade;

class Activity extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogService::class;
    }
}
