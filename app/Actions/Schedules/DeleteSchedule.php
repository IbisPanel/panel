<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Schedules;

use IbisPanel\Contracts\Schedules\DeletesSchedules;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Schedule;

final class DeleteSchedule implements DeletesSchedules
{
    public function delete(Schedule $schedule): void
    {
        $schedule->delete();

        Activity::event('server:schedule.delete')->subject($schedule->server, $schedule)->property('name', $schedule->name)->log();
    }
}
