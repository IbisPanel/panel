<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\CompressesFiles;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class CompressFiles implements CompressesFiles
{
    public function compress(Server $server, ?string $root, array $files): array
    {
        $archive = Daemon::server($server)->files()->compressFiles($root, $files);

        Activity::event('server:file.compress')->subject($server)->property(['directory' => $root, 'files' => $files])->log();

        return $archive;
    }
}
