<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Users;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DisableTwoFactorRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminUsersUpdate];
    }

    // No body; root-admin auth is inherited.
}
