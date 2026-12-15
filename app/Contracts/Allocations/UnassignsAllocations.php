<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;

interface UnassignsAllocations
{
    /**
     * @throws DisplayException
     */
    public function unassign(Server $server, Allocation $allocation): Allocation;
}
