<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Extensions;

use IbisPanel\Services\Extensions\ExtensionManifest;

interface SetsExtensionEnabled
{
    public function setEnabled(string $identifier, bool $enabled, ?ExtensionManifest $manifest = null): void;
}
