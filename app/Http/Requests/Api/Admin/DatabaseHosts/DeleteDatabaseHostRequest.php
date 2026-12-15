<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\DatabaseHosts;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DeleteDatabaseHostRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminDatabaseHostsDelete];
    }
}
