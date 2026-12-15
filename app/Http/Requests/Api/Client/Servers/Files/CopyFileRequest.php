<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Files;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class CopyFileRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::FileCreate->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'location' => ['required', 'string', 'max:2048'],
        ];
    }
}
