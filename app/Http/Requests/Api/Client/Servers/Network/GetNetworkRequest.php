<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Network;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class GetNetworkRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    /**
     * Check that the user has permission to view the allocations for
     * this server.
     */
    public function permission(): string
    {
        return Permissions::AllocationRead->value;
    }
}
