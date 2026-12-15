<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Server;

interface SendsServerPower
{
    public function send(Server $server, string $signal): void;
}
