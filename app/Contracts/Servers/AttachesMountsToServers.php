<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Mount;
use IbisPanel\Models\Server;

interface AttachesMountsToServers
{
    public function attach(Server $server, int $mountId): Mount;
}
