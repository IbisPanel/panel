<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Servers;

use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;
use IbisPanel\Contracts\Servers\UpdatesServerStartup;
use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Facades\Activity;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Servers\UpdateServerStartupRequest;
use IbisPanel\Http\Resources\Api\Admin\ServerResource;
use IbisPanel\Models\Server;
use IbisPanel\Models\User;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Servers', 'Create, update, retrieve, and operate servers.')]
class StartupController extends AdminApiController
{
    /**
     * Update server startup configuration.
     */
    #[Endpoint('Update server startup', 'Updates the egg, Docker image, startup command, environment, and install-script behavior.')]
    #[ResponseFromResource(ServerResource::class, Server::class, description: 'Server startup updated.', factoryStates: ['withRelationships'], resourceKey: 'server')]
    public function __invoke(UpdateServerStartupRequest $request, UpdatesServerStartup $modification, Server $server): ServerResource
    {
        $server = $modification->update($server, $request->actionInput(), User::USER_LEVEL_ADMIN);

        Activity::event('admin:server.startup')
            ->subject($server)
            ->property('name', $server->name)
            ->log();

        return ServerResource::make($server);
    }
}
