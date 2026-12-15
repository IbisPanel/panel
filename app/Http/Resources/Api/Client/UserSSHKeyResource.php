<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Client;

use IbisPanel\Models\UserSSHKey;
use Illuminate\Http\Request;

/**
 * @extends ClientResource<UserSSHKey>
 */
class UserSSHKeyResource extends ClientResource
{
    public function resourceName(): string
    {
        return UserSSHKey::RESOURCE_NAME;
    }

    public function toArray(Request $request): array
    {
        return [
            'name' => $this->resource->name,
            'fingerprint' => $this->resource->fingerprint,
            'public_key' => $this->resource->public_key,
            'created_at' => $this->formatTimestamp($this->resource->created_at),
        ];
    }
}
