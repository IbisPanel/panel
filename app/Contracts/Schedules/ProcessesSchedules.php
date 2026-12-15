<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Schedules;

use IbisPanel\Models\Schedule;
use Throwable;

interface ProcessesSchedules
{
    /**
     * Push the schedule's first task onto the queue worker.
     *
     * @throws Throwable
     */
    public function process(Schedule $schedule, bool $now = false): void;
}
