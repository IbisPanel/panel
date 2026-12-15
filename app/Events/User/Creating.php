<?php

declare(strict_types=1);

namespace IbisPanel\Events\User;

use IbisPanel\Events\Event;
use IbisPanel\Models\User;
use Illuminate\Queue\SerializesModels;

class Creating extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public User $user) {}
}
