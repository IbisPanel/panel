<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Settings;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class SendTestMailRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminSettingsUpdate];
    }
}
