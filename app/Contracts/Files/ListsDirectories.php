<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Files;

use IbisPanel\Exceptions\Http\Connection\DaemonConnectionException;
use IbisPanel\Models\Server;

interface ListsDirectories
{
    /**
     * @return list<DaemonFileObject>
     *
     * @throws DaemonConnectionException
     */
    public function list(Server $server, string $directory = '/'): array;
}
