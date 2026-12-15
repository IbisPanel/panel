<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Server;

interface TogglesServerInstallStatus
{
    /**
     * Flip a server between installed and installing. A server whose install
     * failed must be reinstalled instead.
     *
     * @throws DisplayException
     */
    public function toggle(Server $server): void;
}
