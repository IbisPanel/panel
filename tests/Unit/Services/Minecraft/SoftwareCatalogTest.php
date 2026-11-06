<?php

declare(strict_types=1);

namespace Pterodactyl\Tests\Pest\Unit\Services\Minecraft\SoftwareCatalogTest;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Services\Minecraft\SoftwareCatalog;
use Pterodactyl\Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    Cache::clear();
    Http::preventStrayRequests();
});

test('publisher releases retain stable and experimental distinctions', function (): void {
    Http::fake([
        'piston-meta.mojang.com/*' => Http::response(['versions' => [
            ['id' => '1.21.11', 'type' => 'release'], ['id' => '26w01a', 'type' => 'snapshot'],
        ]]),
        'meta.fabricmc.net/*' => Http::response([
            ['version' => '1.21.11', 'stable' => true], ['version' => '26w01a', 'stable' => false],
        ]),
    ]);

    $catalog = app(SoftwareCatalog::class);
    expect($catalog->versions('vanilla'))->toEqual([
        ['version' => '1.21.11', 'channel' => 'stable'],
        ['version' => '26w01a', 'channel' => 'experimental'],
    ])->and($catalog->versions('fabric'))->toHaveCount(2);
    Http::assertSentCount(2);
});

test('Paper builds expose publisher channel and hash without assuming latest is stable', function (): void {
    Http::fake([
        'fill.papermc.io/v3/projects/paper/versions/*/builds' => Http::response([
            ['id' => 7, 'channel' => 'EXPERIMENTAL', 'downloads' => ['server:default' => ['checksums' => ['sha256' => str_repeat('a', 64)]]]],
            ['id' => 6, 'channel' => 'STABLE', 'downloads' => []],
        ]),
    ]);

    expect(app(SoftwareCatalog::class)->paperBuilds('1.21.11'))->toEqual([
        ['build' => 7, 'channel' => 'experimental', 'sha256' => str_repeat('a', 64)],
        ['build' => 6, 'channel' => 'stable', 'sha256' => null],
    ]);
});

test('unsupported software and malformed versions never reach a publisher', function (): void {
    Http::fake();
    $catalog = app(SoftwareCatalog::class);
    try {
        $catalog->versions('unverified');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        expect($e->getStatusCode())->toBe(422);
    }
    try {
        $catalog->paperBuilds('../escape');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        expect($e->getStatusCode())->toBe(422);
    }
    Http::assertNothingSent();
});
