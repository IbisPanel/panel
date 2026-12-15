<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Servers\Databases;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class ServerDatabaseWriteRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminServerDatabasesUpdate];
    }
}
