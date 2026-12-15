<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Extensions;

use IbisPanel\Exceptions\Extensions\ExtensionAlreadyInstalledException;
use IbisPanel\Services\Extensions\ExtensionManifest;

interface InstallsExtensions
{
    /**
     * A package whose id is already installed replaces that extension only when $replace is set.
     *
     * @throws ExtensionAlreadyInstalledException
     */
    public function install(string $source, bool $enable = false, bool $replace = false): ExtensionManifest;
}
