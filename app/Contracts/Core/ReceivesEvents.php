<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Core;

use IbisPanel\Events\Event;

interface ReceivesEvents
{
    public function handle(Event $notification): void;
}
