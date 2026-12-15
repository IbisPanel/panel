<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Models\Server;

interface WritesFileContents
{
    public function write(Server $server, string $path, string $contents): void;
}
