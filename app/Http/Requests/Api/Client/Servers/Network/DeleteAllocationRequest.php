<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Network;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class DeleteAllocationRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::AllocationDelete->value;
    }
}
