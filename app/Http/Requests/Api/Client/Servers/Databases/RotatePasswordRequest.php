<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Databases;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class RotatePasswordRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    /**
     * Check that the user has permission to rotate the password.
     */
    public function permission(): string
    {
        return Permissions::DatabaseUpdate->value;
    }
}
