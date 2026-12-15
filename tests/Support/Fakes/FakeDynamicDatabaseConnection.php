<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Support\Fakes;

use IbisPanel\Extensions\DynamicDatabaseConnection;
use IbisPanel\Models\DatabaseHost;
use Throwable;

class FakeDynamicDatabaseConnection extends DynamicDatabaseConnection
{
    public ?Throwable $throwOnSet = null;

    /** @var list<array{connection: string, host: DatabaseHost|int, database: string}> */
    public array $setCalls = [];

    public function __construct() {}

    public function set(string $connection, DatabaseHost|int $host, string $database = 'mysql'): void
    {
        $this->setCalls[] = [
            'connection' => $connection,
            'host' => $host,
            'database' => $database,
        ];

        if ($this->throwOnSet !== null) {
            throw $this->throwOnSet;
        }
    }
}
