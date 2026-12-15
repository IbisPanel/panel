<?php

declare(strict_types=1);

namespace IbisPanel\Services\Daemon;

use IbisPanel\Models\Node;
use IbisPanel\Models\Server;

final class DaemonManager
{
    public function server(Server $server, ?Node $node = null): ServerClient
    {
        return ServerClient::forServer($server, $node);
    }

    public function node(Node $node): NodeClient
    {
        return NodeClient::forNode($node);
    }
}
