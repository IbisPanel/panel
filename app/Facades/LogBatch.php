<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use Illuminate\Support\Facades\Facade;
use IbisPanel\Services\Activity\ActivityLogBatchService;

class LogBatch extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogBatchService::class;
    }
}
