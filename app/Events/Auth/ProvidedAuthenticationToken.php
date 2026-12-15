<?php

declare(strict_types=1);

namespace IbisPanel\Events\Auth;

use IbisPanel\Events\Event;
use IbisPanel\Models\User;

class ProvidedAuthenticationToken extends Event
{
    public function __construct(public User $user, public bool $recovery = false) {}
}
