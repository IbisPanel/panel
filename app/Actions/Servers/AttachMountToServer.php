<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use IbisPanel\Contracts\Servers\AttachesMountsToServers;
use IbisPanel\Models\Mount;
use IbisPanel\Models\MountServer;
use IbisPanel\Models\Server;

final class AttachMountToServer implements AttachesMountsToServers
{
    public function attach(Server $server, int $mountId): Mount
    {
        $mount = Mount::query()->availableToServer($server)->whereKey($mountId)->first();
        if ($mount === null) {
            throw (new ModelNotFoundException)->setModel(Mount::class);
        }

        (new MountServer)->forceFill(['mount_id' => $mount->id, 'server_id' => $server->id])->saveOrFail();

        return $mount;
    }
}
