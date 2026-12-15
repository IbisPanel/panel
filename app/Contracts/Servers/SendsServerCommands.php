<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Server;

interface SendsServerCommands
{
    public function send(Server $server, string $command): void;
}
