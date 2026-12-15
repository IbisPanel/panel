<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Extensions;

use IbisPanel\Contracts\Extensions\UpdatesExtensionSettings;
use IbisPanel\Services\Extensions\ExtensionSettingsDefinition;

final readonly class UpdateExtensionSettings implements UpdatesExtensionSettings
{
    public function update(ExtensionSettingsDefinition $definition, array $settings): array
    {
        $definition->update($settings);

        return $definition->schema();
    }
}
