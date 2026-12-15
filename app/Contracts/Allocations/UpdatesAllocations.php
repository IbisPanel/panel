<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Models\Allocation;

interface UpdatesAllocations
{
    public function update(Allocation $allocation, ?string $alias): Allocation;
}
