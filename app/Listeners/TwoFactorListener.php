<?php

declare(strict_types=1);

namespace IbisPanel\Listeners;

use Illuminate\Contracts\Events\Dispatcher;
use IbisPanel\Events\Auth\ProvidedAuthenticationToken;
use IbisPanel\Extensions\Illuminate\Events\Contracts\SubscribesToEvents;
use IbisPanel\Facades\Activity;

class TwoFactorListener implements SubscribesToEvents
{
    public function __invoke(ProvidedAuthenticationToken $event): void
    {
        Activity::event($event->recovery ? 'auth:recovery-token' : 'auth:token')
            ->withRequestMetadata()
            ->subject($event->user)
            ->log();
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(ProvidedAuthenticationToken::class, self::class);
    }
}
