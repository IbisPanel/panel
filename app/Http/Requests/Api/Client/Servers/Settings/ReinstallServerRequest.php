<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Settings;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class ReinstallServerRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::SettingsReinstall->value;
    }
}
