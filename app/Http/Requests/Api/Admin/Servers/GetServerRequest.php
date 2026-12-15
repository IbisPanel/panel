<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Servers;

use IbisPanel\Enum\Permissions;

class GetServerRequest extends GetServersRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminServersRead];
    }
}
