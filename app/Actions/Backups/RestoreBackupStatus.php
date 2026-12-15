<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Backups;

use IbisPanel\Contracts\Backups\RestoresBackupStatuses;
use IbisPanel\Exceptions\Http\HttpForbiddenException;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Backup;
use IbisPanel\Models\Node;

final class RestoreBackupStatus implements RestoresBackupStatuses
{
    public function restoreStatus(string $backupUuid, Node $node, bool $successful): Backup
    {
        $model = Backup::query()->where('uuid', $backupUuid)->firstOrFail();

        throw_unless($model->server->node->is($node), HttpForbiddenException::class, 'Requesting node does not have permission to access this server.');

        $model->server->update(['status' => null]);

        Activity::event($successful ? 'server:backup.restore-complete' : 'server:backup.restore-failed')
            ->subject($model->server, $model)
            ->property('name', $model->name)
            ->log();

        return $model;
    }
}
