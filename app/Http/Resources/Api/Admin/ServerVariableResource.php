<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Admin;

use IbisPanel\Models\EggVariable;
use IbisPanel\Models\ServerVariable;
use Illuminate\Http\Request;

/**
 * @extends AdminResource<EggVariable>
 */
class ServerVariableResource extends AdminResource
{
    public function resourceName(): string
    {
        return ServerVariable::RESOURCE_NAME;
    }

    /**
     * The server variables relation resolves to EggVariable models carrying the server-specific value.
     */
    public function toArray(Request $request): array
    {
        return $this->resource->attributesToArray();
    }
}
