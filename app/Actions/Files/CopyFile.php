<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\CopiesFiles;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class CopyFile implements CopiesFiles
{
    public function copy(Server $server, string $location): void
    {
        Daemon::server($server)->files()->copyFile($location);

        Activity::event('server:file.copy')->subject($server)->property('file', $location)->log();
    }
}
