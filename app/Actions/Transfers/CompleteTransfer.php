<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Transfers;

use IbisPanel\Contracts\Transfers\CompletesTransfers;
use IbisPanel\Events\Server\OperationCompleted;
use IbisPanel\Exceptions\Http\Connection\DaemonConnectionException;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Allocation;
use IbisPanel\Models\Server;
use IbisPanel\Models\ServerTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

final readonly class CompleteTransfer implements CompletesTransfers
{
    public function complete(ServerTransfer $transfer): Server
    {
        $server = DB::transaction(function () use ($transfer): Server {
            Allocation::query()
                ->whereIn('id', [$transfer->old_allocation, ...($transfer->old_additional_allocations ?? [])])
                ->update(['server_id' => null]);

            $server = $transfer->server;
            $server->update([
                'allocation_id' => $transfer->new_allocation,
                'node_id' => $transfer->new_node,
            ]);

            $transfer->update(['successful' => true]);
            Event::dispatch(new OperationCompleted($server->uuid, 'transfer', true, $server->uuid));

            return $server->refresh();
        });

        // Point the delete at the old node so the freshly transferred copy is left alone.
        try {
            Daemon::server($server, $transfer->oldNode)
                ->delete();
        } catch (DaemonConnectionException $daemonConnectionException) {
            Log::warning($daemonConnectionException->getMessage(), ['exception' => $daemonConnectionException, 'transfer_id' => $transfer->id]);
        }

        return $server;
    }
}
