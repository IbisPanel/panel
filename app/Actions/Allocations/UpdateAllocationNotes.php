<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Allocations;

use IbisPanel\Contracts\Allocations\UpdatesAllocationNotes;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Allocation;

final class UpdateAllocationNotes implements UpdatesAllocationNotes
{
    public function update(Allocation $allocation, ?string $notes): Allocation
    {
        $original = $allocation->notes;
        $allocation->forceFill(['notes' => $notes])->save();

        if ($original !== $notes) {
            Activity::event('server:allocation.notes')
                ->subject($allocation->server, $allocation)
                ->property(['allocation' => $allocation->toString(), 'old' => $original, 'new' => $notes])
                ->log();
        }

        return $allocation;
    }
}
