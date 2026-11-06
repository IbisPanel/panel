<?php

declare(strict_types=1);

namespace Pterodactyl\Tests\Pest\Integration\Api\Client\Server\MinecraftSoftwareTest;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Contracts\Files\ListsDirectories;
use Pterodactyl\Enum\Permissions;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Tag;
use Pterodactyl\Tests\Integration\Api\Client\ClientApiIntegrationTestCase;
use RuntimeException;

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

test('review blocks downgrades and incompatible plugin files without writing data', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    DB::table('minecraft_content_profiles')->insert(['server_id' => $server->id, 'software' => 'paper', 'minecraft_version' => '1.21.11', 'loader_version' => null, 'created_at' => now(), 'updated_at' => now()]);
    Http::preventStrayRequests();
    Http::fake([
        'piston-meta.mojang.com/*' => Http::response(['versions' => [['id' => '1.20.1', 'type' => 'release']]]),
        'fill.papermc.io/v3/projects/paper' => Http::response(['versions' => ['1.21' => ['1.21.11'], '1.20' => ['1.20.1']]]),
        'fill.papermc.io/v3/projects/paper/versions/*/builds' => Http::response([['id' => 4, 'channel' => 'STABLE', 'downloads' => []]]),
        'meta.fabricmc.net/*' => Http::response([['version' => '1.20.1', 'stable' => true]]),
    ]);
    app()->instance(ListsDirectories::class, new class implements ListsDirectories
    {
        public function list(Server $server, string $directory = '/'): array
        {
            return match ($directory) {
                '/' => [['name' => 'plugins', 'file' => false], ['name' => 'world', 'file' => false], ['name' => 'paper.jar', 'file' => true]],
                '/plugins' => [['name' => 'example.jar', 'file' => true]],
                default => [],
            };
        }
    });

    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'fabric', 'version' => '1.20.1'])
        ->assertOk()->assertJsonPath('readiness', 'blocked')->assertJsonPath('checks.2.status', 'blocked')->assertJsonPath('checks.4.status', 'blocked');
    expect(DB::table('minecraft_content_profiles')->where('server_id', $server->id)->value('software'))->toBe('paper');
});

test('review rejects an unpublished release before reading Wings files', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    Http::preventStrayRequests();
    Http::fake(['fill.papermc.io/v3/projects/paper' => Http::response(['versions' => ['1.21' => ['1.21.11']]])]);
    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'paper', 'version' => '1.19.1', 'build' => 4])->assertUnprocessable();
});

test('Paper upgrades remain uncertain and Fabric to Paper flags existing mods', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    DB::table('minecraft_content_profiles')->insert(['server_id' => $server->id, 'software' => 'paper', 'minecraft_version' => '1.20.1', 'loader_version' => null, 'created_at' => now(), 'updated_at' => now()]);
    Http::preventStrayRequests();
    Http::fake([
        'fill.papermc.io/v3/projects/paper' => Http::response(['versions' => ['1.21' => ['1.21.11']]]),
        'fill.papermc.io/v3/projects/paper/versions/*/builds' => Http::response([['id' => 7, 'channel' => 'STABLE', 'downloads' => []]]),
    ]);
    app()->instance(ListsDirectories::class, new class implements ListsDirectories
    {
        public function list(Server $server, string $directory = '/'): array
        {
            return $directory === '/' ? [['name' => 'mods', 'file' => false], ['name' => 'world', 'file' => false]] : [['name' => 'mod.jar', 'file' => true]];
        }
    });

    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'paper', 'version' => '1.21.11', 'build' => 7])
        ->assertOk()->assertJsonPath('checks.1.status', 'unknown')->assertJsonPath('checks.3.status', 'blocked')->assertJsonPath('checks.4.status', 'unknown');
    DB::table('minecraft_content_profiles')->where('server_id', $server->id)->update(['software' => 'fabric', 'minecraft_version' => '1.21.11', 'loader_version' => '0.20.1']);
    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'paper', 'version' => '1.21.11', 'build' => 7])
        ->assertOk()->assertJsonPath('current.software', 'fabric')->assertJsonPath('checks.3.status', 'blocked');
});

test('unavailable Wings yields unknown file evidence rather than compatible status', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::FileRead->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    Http::preventStrayRequests();
    Http::fake(['meta.fabricmc.net/*' => Http::response([['version' => '1.21.11', 'stable' => true]])]);
    app()->instance(ListsDirectories::class, new class implements ListsDirectories
    {
        public function list(Server $server, string $directory = '/'): array
        {
            throw new \Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException(new RuntimeException('offline'));
        }
    });

    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'fabric', 'version' => '1.21.11'])
        ->assertOk()->assertJsonPath('checks.0.area', 'wings')->assertJsonPath('checks.0.status', 'unknown')->assertJsonPath('readiness', 'blocked');
});

test('review requires file read permission and Minecraft Java capability', function (): void {
    [$user, $server] = $this->generateTestAccount([Permissions::ControlConsole->value]);
    $server->egg->tags()->syncWithoutDetaching([Tag::query()->firstOrCreate(['slug' => 'minecraft'], ['name' => 'Minecraft'])->id]);
    $server->egg->update(['features' => ['minecraft.java']]);
    Http::preventStrayRequests();
    Http::fake();

    $this->actingAs($user)->postJson($this->link($server, '/minecraft-software/plan'), ['software' => 'paper', 'version' => '1.21.11', 'build' => 1])->assertForbidden();
    Http::assertNothingSent();

    [$authorized, $otherServer] = $this->generateTestAccount([Permissions::FileRead->value]);
    $otherServer->egg->tags()->detach();
    $this->actingAs($authorized)->postJson($this->link($otherServer, '/minecraft-software/plan'), ['software' => 'paper', 'version' => '1.21.11', 'build' => 1])->assertForbidden();
    Http::assertNothingSent();
});
