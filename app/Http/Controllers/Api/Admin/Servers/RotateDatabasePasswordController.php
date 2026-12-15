<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Servers;

use IbisPanel\Contracts\Databases\RotatesDatabasePasswords;
use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Facades\Activity;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Servers\Databases\ServerDatabaseWriteRequest;
use IbisPanel\Http\Resources\Api\Admin\ServerDatabaseResource;
use IbisPanel\Models\Database;
use IbisPanel\Models\Server;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Server Databases', 'Create, inspect, and delete databases assigned to a server.')]
class RotateDatabasePasswordController extends AdminApiController
{
    /**
     * Rotate server database password.
     */
    #[Endpoint('Rotate server database password', 'Rotates the password for a database assigned to a server.')]
    #[ResponseFromResource(ServerDatabaseResource::class, Database::class, description: 'Database password rotated.', resourceKey: 'server_database', include: ['password'])]
    public function __invoke(ServerDatabaseWriteRequest $request, RotatesDatabasePasswords $passwordService, Server $server, Database $database): ServerDatabaseResource
    {
        if ($database->server_id !== $server->id) {
            throw (new ModelNotFoundException)->setModel(Database::class);
        }

        // The action commits its own transaction around the remote user change, so the
        // activity is logged afterwards instead of wrapping a change it cannot undo.
        $passwordService->rotate($database);

        Activity::event('admin:server-database.rotate-password')
            ->subject($database)
            ->property('name', $database->database)
            ->log();

        return ServerDatabaseResource::make($database->refresh())->withIncludes('password');
    }
}
