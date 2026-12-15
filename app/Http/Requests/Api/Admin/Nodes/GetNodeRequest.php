<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Nodes;

use IbisPanel\Enum\Permissions;

class GetNodeRequest extends GetNodesRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminNodesRead];
    }
}
