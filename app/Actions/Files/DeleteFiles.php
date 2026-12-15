<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\DeletesFiles;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class DeleteFiles implements DeletesFiles
{
    public function delete(Server $server, ?string $root, array $files): void
    {
        Daemon::server($server)->files()->deleteFiles($root, $files);

        Activity::event('server:file.delete')->subject($server)->property(['directory' => $root, 'files' => $files])->log();
    }
}
