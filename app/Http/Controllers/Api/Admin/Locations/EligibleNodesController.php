<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Locations;

use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;
use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Locations\GetLocationRequest;
use IbisPanel\Http\Resources\Api\Admin\NodeResource;
use IbisPanel\Http\Resources\Api\ApiResourceCollection;
use IbisPanel\Models\Location;
use IbisPanel\Models\Node;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Locations', 'Create, update, retrieve, and delete physical or logical deployment locations.')]
class EligibleNodesController extends AdminApiController
{
    /**
     * List nodes eligible for location.
     */
    #[Endpoint('List eligible location nodes', 'Returns nodes assigned to a location that can be selected for location-scoped workflows.')]
    #[ResponseFromResource(NodeResource::class, Node::class, description: 'Eligible nodes returned.', collection: true, factoryStates: ['withLocation'], resourceKey: 'node')]
    public function __invoke(GetLocationRequest $request, Location $location): ApiResourceCollection
    {
        return NodeResource::collection($location->nodes);
    }
}
