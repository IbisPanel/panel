<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Databases;

use IbisPanel\Contracts\Databases\DeletesDatabases;
use IbisPanel\Extensions\DynamicDatabaseConnection;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\Database;
use IbisPanel\Services\Databases\DatabaseHostGateway;

final readonly class DeleteDatabase implements DeletesDatabases
{
    public function __construct(
        private DynamicDatabaseConnection $dynamic,
        private DatabaseHostGateway $gateway,
    ) {}

    public function delete(Database $database): ?bool
    {
        $this->dynamic->set('dynamic', $database->relationLoaded('host') ? $database->host : $database->database_host_id);

        $this->gateway->dropDatabase($database->database);
        $this->gateway->dropUser($database->username, $database->remote);
        $this->gateway->flush();

        $deleted = $database->delete();

        Activity::event('server:database.delete')->subject($database->server, $database)->property('name', $database->database)->log();

        return $deleted;
    }
}
