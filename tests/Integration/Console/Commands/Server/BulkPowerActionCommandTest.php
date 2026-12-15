<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Integration\Console\Commands\Server\BulkPowerActionCommandTest;

use IbisPanel\Models\Server;
use IbisPanel\Tests\Integration\IntegrationTestCase;
use IbisPanel\Tests\Support\Fakes\FakeDaemonPower;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(IntegrationTestCase::class, DatabaseTransactions::class);

test('bulk power only targets available servers when server and node filters are combined', function (): void {
    $selectedServer = $this->createServerModel();
    $nodeServer = $this->createServerModel();
    $this->createServerModel(['node_id' => $nodeServer->node_id, 'status' => Server::STATUS_SUSPENDED]);
    $this->createServerModel(['node_id' => $nodeServer->node_id, 'status' => Server::STATUS_INSTALLING]);
    $this->createServerModel();
    $power = new FakeDaemonPower;

    $this->artisan('p:server:bulk-power', [
        'action' => 'start',
        '--servers' => (string) $selectedServer->id,
        '--nodes' => (string) $nodeServer->node_id,
        '--no-interaction' => true,
    ])->assertSuccessful();

    $power->assertSentTimes('start', 2);
    $power->assertSentTo('start', $selectedServer->uuid);
    $power->assertSentTo('start', $nodeServer->uuid);
});
