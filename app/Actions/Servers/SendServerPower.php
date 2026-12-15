<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\SendsServerPower;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class SendServerPower implements SendsServerPower
{
    public function send(Server $server, string $signal): void
    {
        Daemon::server($server)->power($signal);

        Activity::event(mb_strtolower("server:power.{$signal}"))->subject($server)->log();
    }
}
