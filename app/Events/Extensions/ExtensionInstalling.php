<?php

declare(strict_types=1);

namespace IbisPanel\Events\Extensions;

use IbisPanel\Events\Event;
use IbisPanel\Services\Extensions\ExtensionManifest;

class ExtensionInstalling extends Event
{
    public function __construct(
        public ExtensionManifest $manifest,
        public string $source,
    ) {}
}
