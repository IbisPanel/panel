<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Nodes;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class GetUtilizationRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminNodesRead];
    }
}
