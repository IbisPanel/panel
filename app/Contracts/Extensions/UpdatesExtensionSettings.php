<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Extensions;

use IbisPanel\Services\Extensions\ExtensionSettingsDefinition;

interface UpdatesExtensionSettings
{
    /**
     * @param  array<string, mixed>  $settings
     * @return list<ExtensionSettingField>
     */
    public function update(ExtensionSettingsDefinition $definition, array $settings): array;
}
