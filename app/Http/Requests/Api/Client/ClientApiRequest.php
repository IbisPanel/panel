<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client;

use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Models\Server;
use IbisPanel\Models\User;

/**
 * @method User user($guard = null)
 */
class ClientApiRequest extends ApplicationApiRequest
{
    /**
     * Determine if the current user is authorized to perform the requested action against the API.
     */
    public function authorize(): bool
    {
        if ($this instanceof ClientPermissionsRequest) {
            $server = $this->parameter('server', Server::class);

            return $this->user()->can($this->permission(), $server);
        }

        return true;
    }
}
