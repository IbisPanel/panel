<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Databases;

use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\DatabaseHost;

interface DeletesDatabaseHosts
{
    /**
     * A host with databases on it is not deleted.
     *
     * @throws HasActiveServersException
     */
    public function delete(DatabaseHost $host): void;
}
