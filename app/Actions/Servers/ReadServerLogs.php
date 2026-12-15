<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\ReadsServerLogs;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class ReadServerLogs implements ReadsServerLogs
{
    public function read(Server $server, int $lines = self::MAX_LINES): array
    {
        return Daemon::server($server)->logs(max(1, min($lines, self::MAX_LINES)));
    }
}
