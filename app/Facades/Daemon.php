<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use Illuminate\Support\Facades\Facade;
use IbisPanel\Models\Node;
use IbisPanel\Models\Server;
use IbisPanel\Services\Daemon\DaemonManager;
use IbisPanel\Services\Daemon\NodeClient;
use IbisPanel\Services\Daemon\ServerClient;

/**
 * @method static ServerClient server(Server $server, Node|null $node = null)
 * @method static NodeClient node(Node $node)
 *
 * @see DaemonManager
 */
class Daemon extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DaemonManager::class;
    }
}
