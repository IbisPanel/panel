<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Tags;

use IbisPanel\Enum\Permissions;

class GetTagRequest extends GetTagsRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminTagsRead];
    }
}
