<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\ApiKeys;

use IbisPanel\Enum\Permissions;

class UpdateApiKeyRequest extends StoreApiKeyRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminApiKeysUpdate];
    }

    // Same input as creation; rules, actionInput() and getKeyPermissions() are inherited.
}
