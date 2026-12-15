<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\RenamesFiles;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class RenameFiles implements RenamesFiles
{
    public function rename(Server $server, ?string $root, array $files): void
    {
        Daemon::server($server)->files()->renameFiles($root, $files);

        Activity::event('server:file.rename')->subject($server)->property(['directory' => $root, 'files' => $files])->log();
    }
}
