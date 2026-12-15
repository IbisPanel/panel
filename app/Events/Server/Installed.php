<?php

declare(strict_types=1);

namespace IbisPanel\Events\Server;

use IbisPanel\Events\Event;
use IbisPanel\Models\Server;
use Illuminate\Queue\SerializesModels;

class Installed extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Server $server) {}
}
