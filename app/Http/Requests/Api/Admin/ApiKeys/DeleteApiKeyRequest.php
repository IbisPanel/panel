<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\ApiKeys;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DeleteApiKeyRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminApiKeysDelete];
    }
}
