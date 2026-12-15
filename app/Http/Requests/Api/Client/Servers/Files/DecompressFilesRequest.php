<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Files;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;
use IbisPanel\Models\Server;

class DecompressFilesRequest extends ClientApiRequest
{
    /**
     * {@inheritdoc}
     */
    public function authorize(): bool
    {
        $server = $this->parameter('server', Server::class);

        return $this->user()->can(Permissions::FileCreate->value, $server)
            && $this->user()->can(Permissions::FileUpdate->value, $server);
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'root' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'file' => ['required', 'string', 'max:2048'],
        ];
    }
}
