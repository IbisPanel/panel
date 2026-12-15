<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Servers;

use IbisPanel\Contracts\Servers\ReinstallsServers;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Facades\Activity;
use IbisPanel\Facades\Daemon;
use IbisPanel\Models\Server;
use Illuminate\Support\Facades\DB;

final readonly class ReinstallServer implements ReinstallsServers
{
    public function reinstall(Server $server): Server
    {
        throw_unless($server->canBeReinstalled(), DisplayException::class, trans('admin/server.exceptions.skipping_install_script'));

        DB::transaction(function () use ($server): void {
            $server->fill(['status' => Server::STATUS_INSTALLING])->save();
            Daemon::server($server)->reinstall();
        });

        Activity::event('server:reinstall')->subject($server)->log();

        return $server;
    }
}
