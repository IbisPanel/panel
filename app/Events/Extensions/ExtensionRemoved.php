<?php

declare(strict_types=1);

namespace IbisPanel\Events\Extensions;

use IbisPanel\Events\Event;

class ExtensionRemoved extends Event
{
    public function __construct(public string $identifier) {}
}
