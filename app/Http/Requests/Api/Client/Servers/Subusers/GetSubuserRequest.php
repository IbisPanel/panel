<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Subusers;

use IbisPanel\Enum\Permissions;

class GetSubuserRequest extends SubuserRequest
{
    /**
     * Confirm that a user is able to view subusers for the specified server.
     */
    public function permission(): string
    {
        return Permissions::UserRead->value;
    }
}
