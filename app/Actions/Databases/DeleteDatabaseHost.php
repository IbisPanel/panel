<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Databases;

use IbisPanel\Contracts\Databases\DeletesDatabaseHosts;
use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\DatabaseHost;

final readonly class DeleteDatabaseHost implements DeletesDatabaseHosts
{
    public function delete(DatabaseHost $host): void
    {
        if ($host->databases()->exists()) {
            throw new HasActiveServersException(trans('exceptions.databases.delete_has_databases'));
        }

        $host->delete();
    }
}
