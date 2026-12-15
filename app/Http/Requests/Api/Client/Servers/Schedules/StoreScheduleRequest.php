<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Schedules;

use IbisPanel\Actions\Schedules\CreateSchedule;
use IbisPanel\Enum\Permissions;

class StoreScheduleRequest extends ViewScheduleRequest
{
    public function permission(): string
    {
        return Permissions::ScheduleCreate->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateSchedule::rules();
    }
}
