<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Mount;
use IbisPanel\Models\Server;

interface DetachesMountsFromServers
{
    public function detach(Server $server, Mount $mount): void;
}
