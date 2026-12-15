<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\RebuildsServers;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class RebuildServer implements RebuildsServers
{
    public function rebuild(Server $server): void
    {
        Daemon::server($server)->sync();
    }
}
