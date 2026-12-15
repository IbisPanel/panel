<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Databases;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use IbisPanel\Contracts\Databases\RotatesDatabasePasswords;
use IbisPanel\Extensions\DynamicDatabaseConnection;
use IbisPanel\Facades\Activity;
use IbisPanel\Helpers\Utilities;
use IbisPanel\Models\Database;
use IbisPanel\Services\Databases\DatabaseHostGateway;

final readonly class RotateDatabasePassword implements RotatesDatabasePasswords
{
    public function __construct(
        private DynamicDatabaseConnection $dynamic,
        private DatabaseHostGateway $gateway,
    ) {}

    public function rotate(Database $database): string
    {
        $password = Utilities::randomStringWithSpecialCharacters(24);

        DB::transaction(function () use ($database, $password): void {
            $database->newQuery()->whereKey($database->getKey())->lockForUpdate()->firstOrFail();
            $database->update(['password' => Crypt::encrypt($password)]);

            $this->dynamic->set('dynamic', $database->database_host_id);
            $this->gateway->dropUser($database->username, $database->remote);
            $this->gateway->createUser($database->username, $database->remote, $password, $database->max_connections);
            $this->gateway->assignUserToDatabase($database->database, $database->username, $database->remote);
            $this->gateway->flush();
        });

        Activity::event('server:database.rotate-password')->subject($database->server, $database)->property('name', $database->database)->log();

        return $password;
    }
}
