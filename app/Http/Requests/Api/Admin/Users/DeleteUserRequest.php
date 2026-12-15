<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Users;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DeleteUserRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminUsersDelete];
    }
}
