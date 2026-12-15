<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Mounts;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DetachNodeRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminMountsUpdate];
    }
}
