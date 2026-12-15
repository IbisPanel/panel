<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Schedules;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class TriggerScheduleRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::ScheduleUpdate->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [];
    }
}
