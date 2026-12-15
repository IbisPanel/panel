<?php

declare(strict_types=1);

namespace IbisPanel\Events\User;

use Illuminate\Queue\SerializesModels;
use IbisPanel\Events\Event;
use IbisPanel\Models\User;

class Deleting extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public User $user) {}
}
