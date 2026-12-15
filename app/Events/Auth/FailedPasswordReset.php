<?php

declare(strict_types=1);

namespace IbisPanel\Events\Auth;

use Illuminate\Queue\SerializesModels;
use IbisPanel\Events\Event;

class FailedPasswordReset extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public string $ip, public string $email) {}
}
