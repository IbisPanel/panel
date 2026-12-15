<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Models\Server;

interface DeletesFiles
{
    /** @param array<mixed> $files */
    public function delete(Server $server, ?string $root, array $files): void;
}
