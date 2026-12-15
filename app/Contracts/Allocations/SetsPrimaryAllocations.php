<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;

interface SetsPrimaryAllocations
{
    public function setPrimary(Server $server, Allocation $allocation): Allocation;
}
