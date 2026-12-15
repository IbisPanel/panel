<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Client;

use IbisPanel\Models\Egg;
use Illuminate\Http\Request;

/**
 * @extends ClientResource<Egg>
 */
class EggResource extends ClientResource
{
    public function resourceName(): string
    {
        return Egg::RESOURCE_NAME;
    }

    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->resource->uuid,
            'name' => $this->resource->name,
        ];
    }
}
