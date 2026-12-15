<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Schedules;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Schedule;
use IbisPanel\Models\Server;

interface CreatesSchedules
{
    /**
     * The input is validated here, and cron fields that do not form a valid expression are
     * refused.
     *
     * @param  array<string, mixed>  $input  name, is_active, minute, hour, day_of_month, month, day_of_week and only_when_online
     *
     * @throws DisplayException
     */
    public function create(Server $server, array $input): Schedule;
}
