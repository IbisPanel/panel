<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Servers;

use IbisPanel\Enum\Permissions;

class DeleteServerRequest extends ServerWriteRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminServersDelete];
    }
}
