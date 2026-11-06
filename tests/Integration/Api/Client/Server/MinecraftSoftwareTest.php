<?php

declare(strict_types=1);

namespace Pterodactyl\Tests\Pest\Integration\Api\Client\Server\MinecraftSoftwareTest;

use Illuminate\Support\Facades\Http;
use Pterodactyl\Enum\Permissions;
use Pterodactyl\Models\Tag;
use Pterodactyl\Tests\Integration\Api\Client\ClientApiIntegrationTestCase;

uses(ClientApiIntegrationTestCase::class);

test('an authorized Minecraft Java user can inspect published software without changing the profile', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    Http::preventStrayRequests();
    Http::fake([
        'piston-meta.mojang.com/*' => Http::response(['versions' => [['id' => '1.21.11', 'type' => 'release']]]),
        'fill.papermc.io/v3/projects/paper' => Http::response(['versions' => ['1.21' => ['1.21.11']]]),
        'meta.fabricmc.net/*' => Http::response([['version' => '1.21.11', 'stable' => true]]),
    ]);

    $this->actingAs($user)->getJson($this->link($server, '/minecraft-software'))
        ->assertOk()->assertJsonPath('catalog.0.install_supported', false)
        ->assertJsonPath('catalog.1.versions.0.version', '1.21.11')
        ->assertJsonPath('installed', null);
});

test('non Minecraft servers and users without file read cannot access software catalog', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->detach();
    Http::preventStrayRequests();
    Http::fake();
    $this->actingAs($user)->getJson($this->link($server, '/minecraft-software'))->assertForbidden();
    Http::assertNothingSent();

    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    [$other] = $this->generateTestAccount();
    $this->actingAs($other)->getJson($this->link($server, '/minecraft-software'))->assertNotFound();
    Http::assertNothingSent();
});
