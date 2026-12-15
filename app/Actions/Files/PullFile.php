<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\PullsFiles;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class PullFile implements PullsFiles
{
    public function pull(Server $server, string $url, ?string $directory, array $options): void
    {
        Daemon::server($server)->files()->pull($url, $directory, $options);

        Activity::event('server:file.pull')->subject($server)->property(['directory' => $directory, 'url' => $url])->log();
    }
}
