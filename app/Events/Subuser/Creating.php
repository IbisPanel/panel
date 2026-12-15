<?php

declare(strict_types=1);

namespace IbisPanel\Events\Subuser;

use Illuminate\Queue\SerializesModels;
use IbisPanel\Events\Event;
use IbisPanel\Models\Subuser;

class Creating extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Subuser $subuser) {}
}
