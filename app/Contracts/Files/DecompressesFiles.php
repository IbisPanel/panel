<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Models\Server;

interface DecompressesFiles
{
    public function decompress(Server $server, ?string $root, string $file): void;
}
