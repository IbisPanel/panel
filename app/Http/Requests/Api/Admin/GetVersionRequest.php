<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin;

use IbisPanel\Enum\Permissions;

class GetVersionRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminVersionRead];
    }
}
