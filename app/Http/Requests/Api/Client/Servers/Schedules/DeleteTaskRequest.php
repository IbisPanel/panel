<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Schedules;

use IbisPanel\Enum\Permissions;

class DeleteTaskRequest extends ViewScheduleRequest
{
    public function permission(): string
    {
        return Permissions::ScheduleUpdate->value;
    }
}
