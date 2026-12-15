<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Application\Servers;

use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Http\Controllers\Api\Application\ApplicationApiController;
use IbisPanel\Http\Requests\Api\Application\Servers\GetExternalServerRequest;
use IbisPanel\Http\Resources\Api\Application\ServerResource;
use IbisPanel\Models\Server;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Application API', 'Root administrator endpoints for managing panel resources using application API tokens.')]
#[Subgroup('Servers', 'Create, update, retrieve, manage, and delete servers.')]
class ExternalServerController extends ApplicationApiController
{
    /**
     * Retrieve a specific server from the database using its external ID.
     */
    #[Endpoint('Get server by external ID', 'Returns a single server by its external identifier.')]
    #[ResponseFromResource(ServerResource::class, Server::class, factoryStates: ['withRelationships'], resourceKey: 'server')]
    public function index(GetExternalServerRequest $request, string $external_id): ServerResource
    {
        $server = Server::query()->where('external_id', $external_id)->firstOrFail();

        return ServerResource::make($server);
    }
}
