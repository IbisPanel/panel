<?php

declare(strict_types=1);

namespace IbisPanel\Observers;

use IbisPanel\Events\User\Created;
use IbisPanel\Events\User\Creating;
use IbisPanel\Events\User\Deleted;
use IbisPanel\Events\User\Deleting;
use IbisPanel\Models\User;

class UserObserver
{
    protected string $uuid;

    /**
     * Listen to the User creating event.
     */
    public function creating(User $user): void
    {
        event(new Creating($user));
    }

    /**
     * Listen to the User created event.
     */
    public function created(User $user): void
    {
        event(new Created($user));
    }

    /**
     * Listen to the User deleting event.
     */
    public function deleting(User $user): void
    {
        event(new Deleting($user));
    }

    /**
     * Listen to the User deleted event.
     */
    public function deleted(User $user): void
    {
        event(new Deleted($user));
    }
}
