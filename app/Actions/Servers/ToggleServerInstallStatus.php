<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\TogglesServerInstallStatus;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Server;

final readonly class ToggleServerInstallStatus implements TogglesServerInstallStatus
{
    public function toggle(Server $server): void
    {
        if ($server->status === Server::STATUS_INSTALL_FAILED) {
            throw new DisplayException(trans('admin/server.exceptions.marked_as_failed'));
        }

        $server->forceFill([
            'status' => $server->isInstalled() ? Server::STATUS_INSTALLING : null,
        ])->saveOrFail();
    }
}
