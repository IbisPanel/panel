<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;

interface AssignsAvailableAllocations
{
    /** @throws DisplayException */
    public function assignAvailable(Server $server): Allocation;
}
