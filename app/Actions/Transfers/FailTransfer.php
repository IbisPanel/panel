<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Transfers;

use IbisPanel\Contracts\Transfers\FailsTransfers;
use IbisPanel\Events\Server\OperationCompleted;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\ServerTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

final readonly class FailTransfer implements FailsTransfers
{
    public function fail(ServerTransfer $transfer): void
    {
        DB::transaction(function () use ($transfer): void {
            $transfer->forceFill(['successful' => false])->saveOrFail();

            Allocation::query()
                ->whereIn('id', [$transfer->new_allocation, ...($transfer->new_additional_allocations ?? [])])
                ->update(['server_id' => null]);

            Event::dispatch(new OperationCompleted($transfer->server->uuid, 'transfer', false, $transfer->server->uuid));
        });
    }
}
