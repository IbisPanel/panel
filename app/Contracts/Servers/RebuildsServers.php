<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Server;

interface RebuildsServers
{
    public function rebuild(Server $server): void;
}
