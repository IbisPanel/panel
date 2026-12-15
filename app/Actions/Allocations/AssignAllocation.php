<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Allocations;

use Illuminate\Support\Facades\DB;
use IbisPanel\Contracts\Allocations\AssignsAllocations;
use IbisPanel\Contracts\Allocations\AssignsAvailableAllocations;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;

final readonly class AssignAllocation implements AssignsAllocations
{
    public function __construct(private AssignsAvailableAllocations $assignable) {}

    public function assign(Server $server): Allocation
    {
        return DB::transaction(function () use ($server): Allocation {
            throw_if($server->allocations()->lockForUpdate()->count() >= $server->allocation_limit, DisplayException::class, 'Cannot assign additional allocations to this server: limit has been reached.');

            return $this->assignable->assignAvailable($server);
        });
    }
}
