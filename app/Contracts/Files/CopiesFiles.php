<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Models\Server;

interface CopiesFiles
{
    public function copy(Server $server, string $location): void;
}
