<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Models\Server;

interface CreatesDirectories
{
    public function create(Server $server, string $name, string $root): void;
}
