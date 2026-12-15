<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\ReadsServerState;
use IbisPanel\Data\ServerState;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;
use Illuminate\Support\Facades\Cache;

final readonly class ReadServerState implements ReadsServerState
{
    private const int CACHE_SECONDS = 20;

    public function read(Server $server): ServerState
    {
        $stats = Cache::remember(
            "resources:$server->uuid",
            now()->addSeconds(self::CACHE_SECONDS),
            fn (): array => Daemon::server($server)->details(),
        );

        return ServerState::fromDaemon($stats);
    }
}
