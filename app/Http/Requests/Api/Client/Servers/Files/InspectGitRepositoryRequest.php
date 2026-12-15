<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Files;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class InspectGitRepositoryRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::FileRead->value;
    }

    public function rules(): array
    {
        return ['url' => ['required', 'string', 'max:500']];
    }
}
