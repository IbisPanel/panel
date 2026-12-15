<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\ChangesFilePermissions;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class ChangeFilePermissions implements ChangesFilePermissions
{
    public function change(Server $server, ?string $root, array $files): void
    {
        Daemon::server($server)->files()->chmodFiles($root, $files);

        Activity::event('server:file.chmod')->subject($server)->property(['directory' => $root, 'files' => $files])->log();
    }
}
