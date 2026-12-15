<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Servers;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class ServerWriteRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminServersUpdate];
    }
}
