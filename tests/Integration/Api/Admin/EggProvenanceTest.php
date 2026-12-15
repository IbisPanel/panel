<?php

declare(strict_types=1);

use IbisPanel\Contracts\Eggs\ExportsEggs;
use IbisPanel\Models\Egg;
use IbisPanel\Models\Server;
use IbisPanel\Models\User;
use IbisPanel\Support\EggProvenance;
use IbisPanel\Tests\Integration\IntegrationTestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\File;

uses(IntegrationTestCase::class, DatabaseTransactions::class);

it('backs up a verified workload and preserves its ID, original metadata and server assignment', function (): void {
    $egg = Egg::factory()->create([
        'author' => 'admin@ibispanel.local',
        'startup' => '/usr/local/bin/node /home/container/index.js',
        'docker_images' => ['Node.js' => 'ibispanel/node-http:24.22.2'],
        'script_install' => <<<'SCRIPT'
#!/bin/sh
set -eu
mkdir -p /mnt/server
printf '%s\n' 'Upload index.js through the IbisPanel file manager.'
SCRIPT,
    ]);
    $server = Server::factory()->withRelationships()->create(['egg_id' => $egg->id]);
    $thirdParty = Egg::factory()->create(['author' => 'parker@pterodactyl.io']);
    $previous = $egg->fresh()->getRawOriginal();
    $root = storage_path();
    $temporary = storage_path('framework/testing/egg-provenance-'.$egg->uuid);
    $this->app->useStoragePath($temporary);

    try {
        $this->artisan('ibis:egg:classify')->expectsOutput('Matching unclassified records: 1')->assertSuccessful();
        $this->assertNull($egg->fresh()->ibispanel_source);
        $this->artisan('ibis:egg:classify', ['--apply' => true])->expectsOutput('Records updated: 1')->assertSuccessful();
        $this->artisan('ibis:egg:classify', ['--apply' => true])->expectsOutput('Records updated: 0')->assertSuccessful();
        $backup = File::files("$temporary/app/private/egg-provenance");
        expect($backup)->toHaveCount(1);
        expect(json_decode($backup[0]->getContents(), true, flags: JSON_THROW_ON_ERROR)[$egg->id])->toEqual($previous);
    } finally {
        $this->app->useStoragePath($root);
        File::deleteDirectory($temporary);
    }

    expect($egg->fresh()->getRawOriginal())->toEqual([...$previous, 'ibispanel_source' => 'node-http'])
        ->and($server->fresh()->egg_id)->toBe($egg->id)
        ->and($thirdParty->fresh()->author)->toBe('parker@pterodactyl.io')
        ->and($thirdParty->fresh()->ibispanel_source)->toBeNull();

    $this->actingAs(User::factory()->admin()->create())->getJson("/api/admin/eggs/{$egg->id}")
        ->assertOk()->assertJsonPath('attributes.provenance.maintainer', 'IbisPanel Software');
    expect(EggProvenance::describe($thirdParty)['original_author'])->toBe('parker@pterodactyl.io');
    $export = json_decode(app(ExportsEggs::class)->export($egg->fresh()), true, flags: JSON_THROW_ON_ERROR);
    expect($export['meta']['ibispanel']['maintainer'])->toBe('IbisPanel Software');
    expect($export['author'])->toBe($previous['author']);
});
