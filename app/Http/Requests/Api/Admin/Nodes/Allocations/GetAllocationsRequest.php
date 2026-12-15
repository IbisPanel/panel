<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Nodes\Allocations;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class GetAllocationsRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminAllocationsRead];
    }
}
