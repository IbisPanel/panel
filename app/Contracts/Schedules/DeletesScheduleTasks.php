<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Schedules;

use IbisPanel\Models\Schedule;
use IbisPanel\Models\Task;
use Throwable;

interface DeletesScheduleTasks
{
    /**
     * The gap the task leaves in the schedule's sequence is closed.
     *
     * @throws Throwable
     */
    public function delete(Schedule $schedule, Task $task): void;
}
