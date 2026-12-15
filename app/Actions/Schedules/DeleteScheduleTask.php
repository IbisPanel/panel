<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Schedules;

use IbisPanel\Contracts\Schedules\DeletesScheduleTasks;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Schedule;
use IbisPanel\Models\Task;
use Illuminate\Support\Facades\DB;

final readonly class DeleteScheduleTask implements DeletesScheduleTasks
{
    public function delete(Schedule $schedule, Task $task): void
    {
        DB::transaction(function () use ($schedule, $task): void {
            $schedule = $schedule->newQuery()->whereKey($schedule->getKey())->lockForUpdate()->firstOrFail();
            $task = $schedule->tasks()->whereKey($task->getKey())->firstOrFail();

            $schedule->tasks()
                ->where('sequence_id', '>', $task->sequence_id)
                ->decrement('sequence_id');

            $task->delete();
        });

        Activity::event('server:task.delete')->subject($schedule->server, $schedule, $task)->property('name', $schedule->name)->log();
    }
}
