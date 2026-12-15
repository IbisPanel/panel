<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Allocations;

use Illuminate\Support\Collection;
use IbisPanel\Contracts\Allocations\AssignsAvailableAllocations;
use IbisPanel\Contracts\Allocations\CreatesAllocations;
use IbisPanel\Data\AllocationRange;
use IbisPanel\Exceptions\Service\Allocation\AutoAllocationNotEnabledException;
use IbisPanel\Exceptions\Service\Allocation\NoAutoAllocationSpaceAvailableException;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;
use UnexpectedValueException;

final readonly class AssignAvailableAllocation implements AssignsAvailableAllocations
{
    public function __construct(private CreatesAllocations $allocations) {}

    public function assignAvailable(Server $server): Allocation
    {
        throw_unless(config('ibispanel.client_features.allocations.enabled'), AutoAllocationNotEnabledException::class);
        $primaryAllocation = $server->allocation ?? throw new UnexpectedValueException('The server does not have a primary allocation.');
        $allocation = $server->node->allocations()->lockForUpdate()->where('ip', $primaryAllocation->ip)->whereNull('server_id')->inRandomOrder()->first();

        if ($allocation === null) {
            $start = config('ibispanel.client_features.allocations.range_start');
            $end = config('ibispanel.client_features.allocations.range_end');
            $range = AllocationRange::fromConfig($start, $end);
            throw_unless($range instanceof AllocationRange, NoAutoAllocationSpaceAvailableException::class);
            $ports = $server->node->allocations()->where('ip', $primaryAllocation->ip)->whereBetween('port', [$range->start, $range->end])->get(['port'])->map(fn (Allocation $allocation): int => $allocation->port)->all();
            $available = array_diff(range($range->start, $range->end), $ports);
            throw_if($available === [], NoAutoAllocationSpaceAvailableException::class);
            $port = Collection::make($available)->random();
            $this->allocations->create($server->node, ['allocation_ip' => $primaryAllocation->ip, 'allocation_ports' => [$port]]);
            $allocation = $server->node->allocations()->lockForUpdate()->where('ip', $primaryAllocation->ip)->where('port', $port)->firstOrFail();
        }

        $allocation->update(['server_id' => $server->id]);

        Activity::event('server:allocation.create')->subject($server, $allocation)->property('allocation', $allocation->toString())->log();

        return $allocation;
    }
}
