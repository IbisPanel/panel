<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Nodes;

use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Nodes\Allocations\GetAllocationsRequest;
use IbisPanel\Http\Resources\Api\Admin\AllocationResource;
use IbisPanel\Http\Resources\Api\ApiResourceCollection;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Node;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\QueryParam;
use Knuckles\Scribe\Attributes\Subgroup;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Node Allocations', 'Create, update, retrieve, and delete node allocations.')]
class AvailableAllocationsController extends AdminApiController
{
    /**
     * Return available allocations for node.
     */
    #[Endpoint('List available node allocations', 'Returns unassigned allocations for a node.')]
    #[QueryParam('filter[ip]', 'string', 'Filter allocations by exact IP address.', example: '192.168.1.1')]
    #[QueryParam('filter[port]', 'integer', 'Filter allocations by exact port.', example: 25565)]
    #[QueryParam('filter[ip_alias]', 'string', 'Filter allocations by IP alias.', example: 'game.example.com')]
    #[QueryParam('sort', 'string', 'Sort allocations by id, ip, or port. Prefix with a hyphen for descending order.', example: 'port')]
    #[QueryParam('per_page', 'integer', 'Results to return per page.', example: 50)]
    #[ResponseFromResource(AllocationResource::class, Allocation::class, description: 'Available allocations returned.', collection: true, resourceKey: 'allocation', paginate: 50)]
    public function __invoke(GetAllocationsRequest $request, Node $node): ApiResourceCollection
    {
        $allocations = QueryBuilder::for($node->allocations()->whereNull('server_id'))
            ->allowedFilters([
                AllowedFilter::exact('ip'),
                AllowedFilter::exact('port'),
                'ip_alias',
            ])
            ->allowedSorts(['id', 'ip', 'port'])
            ->paginate($request->perPage());

        return AllocationResource::collection($allocations);
    }
}
