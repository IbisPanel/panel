<?php

declare(strict_types=1);

use IbisPanel\Support\ProductLinks;
use IbisPanel\Tests\TestCase;

uses(TestCase::class);

it('provides first-party repositories and excludes missing or unsuitable destinations', function (): void {
    expect(ProductLinks::all())
        ->toHaveKey('documentation', 'https://github.com/IbisPanel/docs')
        ->toHaveKey('source', 'https://github.com/IbisPanel/panel')
        ->not->toHaveKeys(['community', 'support']);

    config()->set('ibispanel.links', [
        'website' => 'https://ibispanel.online/',
        'support' => 'javascript:alert(1)',
        'community' => 'https://discord.gg/pterodactyl',
        'documentation' => 'https://docs.pterodactyl.io/v2/',
        'source' => 'https://user@github.com/IbisPanel/panel',
    ]);

    expect(ProductLinks::all())->toBe(['website' => 'https://ibispanel.online/']);
});
