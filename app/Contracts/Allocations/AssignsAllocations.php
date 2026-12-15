<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;
use Throwable;

interface AssignsAllocations
{
    /**
     * @throws DisplayException
     * @throws Throwable
     */
    public function assign(Server $server): Allocation;
}
