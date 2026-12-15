<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Client;

use IbisPanel\Models\User;
use Illuminate\Http\Request;

/**
 * @extends ClientResource<User>
 */
class AccountResource extends ClientResource
{
    public function resourceName(): string
    {
        return 'user';
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'admin' => $this->resource->root_admin,
            'username' => $this->resource->username,
            'email' => $this->resource->email,
            'first_name' => $this->resource->name_first,
            'last_name' => $this->resource->name_last,
            'language' => $this->resource->language,
            'appearance_mode' => $this->resource->getAttributes()['appearance_mode'] ?? null,
            'sound_preferences' => $this->resource->sound_preferences ?? User::SOUND_DEFAULTS,
        ];
    }
}
