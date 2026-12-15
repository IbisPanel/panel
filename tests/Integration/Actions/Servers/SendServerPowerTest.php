<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Integration\Actions\Servers\SendServerPowerTest;

use IbisPanel\Contracts\Servers\SendsServerCommands;
use IbisPanel\Contracts\Servers\SendsServerPower;
use IbisPanel\Tests\Integration\IntegrationTestCase;
use IbisPanel\Tests\Support\Fakes\FakeDaemonCommand;
use IbisPanel\Tests\Support\Fakes\FakeDaemonPower;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(IntegrationTestCase::class, DatabaseTransactions::class);

test('a power signal sent without the http api is logged on the server', function (): void {
    new FakeDaemonPower;
    $server = $this->createServerModel();

    $this->app->make(SendsServerPower::class)->send($server, 'restart');

    $this->assertActivityOn('server:power.restart', $server);
});

test('a command sent without the http api is logged on the server', function (): void {
    new FakeDaemonCommand;
    $server = $this->createServerModel();

    $this->app->make(SendsServerCommands::class)->send($server, 'say hi');

    expect($this->assertActivityOn('server:console.command', $server)->properties->get('command'))->toBe('say hi');
});
