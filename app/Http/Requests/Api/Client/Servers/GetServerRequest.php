<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers;

use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class GetServerRequest extends ClientApiRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
