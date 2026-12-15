<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\ListsDirectories;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class ListDirectory implements ListsDirectories
{
    public function list(Server $server, string $directory = '/'): array
    {
        return Daemon::server($server)->files()->getDirectory($directory);
    }
}
