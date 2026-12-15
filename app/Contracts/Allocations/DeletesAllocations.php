<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Allocations;

use IbisPanel\Exceptions\Service\Allocation\ServerUsingAllocationException;
use IbisPanel\Models\Allocation;

interface DeletesAllocations
{
    /**
     * An allocation a server is using is not deleted.
     *
     * @throws ServerUsingAllocationException
     */
    public function delete(Allocation $allocation): void;
}
