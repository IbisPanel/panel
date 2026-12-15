<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\CreatesDirectories;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class CreateDirectory implements CreatesDirectories
{
    public function create(Server $server, string $name, string $root): void
    {
        Daemon::server($server)->files()->createDirectory($name, $root);

        Activity::event('server:file.create-directory')->subject($server)->property(['name' => $name, 'directory' => $root])->log();
    }
}
