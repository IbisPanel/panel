<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Application;

use IbisPanel\Models\Egg;
use IbisPanel\Models\EggVariable;
use Illuminate\Http\Request;

/**
 * @extends ApplicationResource<EggVariable>
 */
class EggVariableResource extends ApplicationResource
{
    public function resourceName(): string
    {
        return Egg::RESOURCE_NAME;
    }

    public function toArray(Request $request): array
    {
        return $this->resource->attributesToArray();
    }
}
