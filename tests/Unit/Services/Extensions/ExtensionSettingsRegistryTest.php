<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Unit\Services\Extensions\ExtensionSettingsRegistryTest;

use IbisPanel\Services\Extensions\ExtensionSettingDefinition;
use IbisPanel\Services\Extensions\ExtensionSettings;
use IbisPanel\Services\Extensions\ExtensionSettingsDefinition;
use IbisPanel\Services\Extensions\ExtensionSettingsRegistry;
use IbisPanel\Tests\TestCase;

uses(TestCase::class);
test('registry stores and returns definitions by identifier', function () {
    $registry = new ExtensionSettingsRegistry();
    $definition = new ExtensionSettingsDefinition(new ExtensionSettings('demo'), [ExtensionSettingDefinition::make('flag', 'flag', true)]);
    expect($registry->has('demo'))->toBeFalse();
    expect($registry->get('demo'))->toBeNull();
    $registry->register('demo', $definition);
    expect($registry->has('demo'))->toBeTrue();
    expect($registry->get('demo'))->toBe($definition);
});
