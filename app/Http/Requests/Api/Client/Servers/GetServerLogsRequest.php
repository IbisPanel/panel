<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Contracts\Servers\ReadsServerLogs;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class GetServerLogsRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    /**
     * Console output is what Wings streams to every websocket connection, so
     * reading it over HTTP requires the same permission as connecting.
     */
    public function permission(): string
    {
        return Permissions::WebsocketConnect->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'lines' => ['sometimes', 'integer', 'min:1', 'max:'.ReadsServerLogs::MAX_LINES],
        ];
    }
}
