<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Files;

use IbisPanel\Contracts\Files\ReadsFileContents;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;

final readonly class ReadFileContents implements ReadsFileContents
{
    public function read(Server $server, string $path, ?int $maxBytes = null): string
    {
        return Daemon::server($server)->files()->getContent(
            $path,
            $maxBytes ?? config('ibispanel.files.max_edit_size')
        );
    }
}
