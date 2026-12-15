<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Allocations;

use IbisPanel\Contracts\Allocations\DeletesAllocations;
use IbisPanel\Exceptions\Service\Allocation\ServerUsingAllocationException;
use IbisPanel\Models\Allocation;

final class DeleteAllocation implements DeletesAllocations
{
    public function delete(Allocation $allocation): void
    {
        if ($allocation->server_id !== null) {
            throw new ServerUsingAllocationException(trans('exceptions.allocations.server_using'));
        }

        $allocation->delete();
    }
}
