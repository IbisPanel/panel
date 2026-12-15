<?php

declare(strict_types=1);

namespace IbisPanel\Events\Server;

use Illuminate\Queue\SerializesModels;
use IbisPanel\Events\Event;
use IbisPanel\Models\Server;

class Installed extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Server $server) {}
}
