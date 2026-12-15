<?php

declare(strict_types=1);

namespace IbisPanel\Events\Subuser;

use IbisPanel\Events\Event;
use IbisPanel\Models\Subuser;
use Illuminate\Queue\SerializesModels;

class Deleting extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Subuser $subuser) {}
}
