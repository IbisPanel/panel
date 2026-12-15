<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Allocations;

use IbisPanel\Contracts\Allocations\UpdatesAllocations;
use IbisPanel\Models\Allocation;

final class UpdateAllocation implements UpdatesAllocations
{
    public function update(Allocation $allocation, ?string $alias): Allocation
    {
        $allocation->forceFill([
            'ip_alias' => empty($alias) ? null : $alias,
        ])->saveOrFail();

        return $allocation;
    }
}
