<?php

declare(strict_types=1);

namespace IbisPanel\Events\Extensions;

use IbisPanel\Events\Event;
use Throwable;

class ExtensionLoadFailed extends Event
{
    public function __construct(
        public string $identifier,
        public string $phase,
        public string $reason,
        public ?Throwable $exception = null,
    ) {}
}
