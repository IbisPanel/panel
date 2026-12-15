<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Server;
use Throwable;

interface DeletesServers
{
    public function withForce(bool $bool = true): self;

    /**
     * @throws Throwable
     * @throws DisplayException
     */
    public function delete(Server $server): void;
}
