<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Servers;

use IbisPanel\Contracts\Backups\TogglesBackupLocks;
use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Facades\Activity;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Servers\Backups\ToggleBackupRequest;
use IbisPanel\Http\Resources\Api\Admin\BackupResource;
use IbisPanel\Models\Backup;
use IbisPanel\Models\Server;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Server Backups', 'Inspect and lock backups assigned to a server.')]
class ToggleBackupController extends AdminApiController
{
    /**
     * Toggle backup lock state.
     */
    #[Endpoint('Toggle server backup lock', 'Toggles whether a server backup is locked against deletion.')]
    #[ResponseFromResource(BackupResource::class, Backup::class, description: 'Server backup lock state toggled.', resourceKey: 'backup')]
    public function __invoke(ToggleBackupRequest $request, TogglesBackupLocks $toggle, Server $server, Backup $backup): BackupResource
    {
        if ($backup->server_id !== $server->id) {
            throw (new ModelNotFoundException)->setModel(Backup::class);
        }

        $backup = $toggle->toggle($backup);

        Activity::event('admin:server-backup.toggle-lock')
            ->subject($backup)
            ->property(['name' => $backup->name, 'locked' => $backup->is_locked])
            ->log();

        return BackupResource::make($backup);
    }
}
