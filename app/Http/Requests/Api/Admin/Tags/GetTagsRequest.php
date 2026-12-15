<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Tags;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class GetTagsRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminTagsRead];
    }
}
