<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Schedules;

use IbisPanel\Models\Schedule;

interface DeletesSchedules
{
    public function delete(Schedule $schedule): void;
}
