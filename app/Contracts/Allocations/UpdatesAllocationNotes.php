<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Models\Allocation;

interface UpdatesAllocationNotes
{
    public function update(Allocation $allocation, ?string $notes): Allocation;
}
