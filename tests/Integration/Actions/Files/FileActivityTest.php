<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Integration\Actions\Files\FileActivityTest;

use IbisPanel\Contracts\Files\DeletesFiles;
use IbisPanel\Contracts\Files\WritesFileContents;
use IbisPanel\Tests\Integration\IntegrationTestCase;
use IbisPanel\Tests\Support\Fakes\FakeDaemonFile;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(IntegrationTestCase::class, DatabaseTransactions::class);

test('file changes made without the http api are logged on the server', function (): void {
    new FakeDaemonFile;
    $server = $this->createServerModel();

    $this->app->make(WritesFileContents::class)->write($server, '/server.properties', 'motd=hi');
    $this->app->make(DeletesFiles::class)->delete($server, '/logs', ['latest.log']);

    expect($this->assertActivityOn('server:file.write', $server)->properties->all())->toBe(['file' => '/server.properties'])
        ->and($this->assertActivityOn('server:file.delete', $server)->properties->all())->toBe(['directory' => '/logs', 'files' => ['latest.log']]);
});
