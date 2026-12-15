<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use IbisPanel\Services\Activity\ActivityLogBatchService;
use Illuminate\Support\Facades\Facade;

class LogBatch extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogBatchService::class;
    }
}
