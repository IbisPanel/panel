<?php

declare(strict_types=1);

namespace IbisPanel\Observers;

use IbisPanel\Events\Subuser\Created;
use IbisPanel\Events\Subuser\Creating;
use IbisPanel\Events\Subuser\Deleted;
use IbisPanel\Events\Subuser\Deleting;
use IbisPanel\Models\Subuser;
use IbisPanel\Notifications\AddedToServer;
use IbisPanel\Notifications\RemovedFromServer;

class SubuserObserver
{
    /**
     * Listen to the Subuser creating event.
     */
    public function creating(Subuser $subuser): void
    {
        event(new Creating($subuser));
    }

    /**
     * Listen to the Subuser created event.
     */
    public function created(Subuser $subuser): void
    {
        event(new Created($subuser));

        $subuser->user->notify(new AddedToServer([
            'user' => $subuser->user->name_first ?? $subuser->user->username,
            'name' => $subuser->server->name,
            'uuidShort' => $subuser->server->uuidShort,
        ]));
    }

    /**
     * Listen to the Subuser deleting event.
     */
    public function deleting(Subuser $subuser): void
    {
        event(new Deleting($subuser));
    }

    /**
     * Listen to the Subuser deleted event.
     */
    public function deleted(Subuser $subuser): void
    {
        event(new Deleted($subuser));

        $subuser->user->notify(new RemovedFromServer([
            'user' => $subuser->user->name_first ?? $subuser->user->username,
            'name' => $subuser->server->name,
        ]));
    }
}
