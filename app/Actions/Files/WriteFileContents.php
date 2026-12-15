<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\WritesFileContents;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class WriteFileContents implements WritesFileContents
{
    public function write(Server $server, string $path, string $contents): void
    {
        Daemon::server($server)->files()->putContent($path, $contents);

        Activity::event('server:file.write')->subject($server)->property('file', $path)->log();
    }
}
