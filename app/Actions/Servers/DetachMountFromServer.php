<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\DetachesMountsFromServers;
use IbisPanel\Models\Mount;
use IbisPanel\Models\MountServer;
use IbisPanel\Models\Server;

final readonly class DetachMountFromServer implements DetachesMountsFromServers
{
    public function detach(Server $server, Mount $mount): void
    {
        MountServer::query()->where('mount_id', $mount->id)->where('server_id', $server->id)->delete();
    }
}
