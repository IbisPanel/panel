<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Databases;

use Exception;
use IbisPanel\Models\Database;

interface DeletesDatabases
{
    /** @throws Exception */
    public function delete(Database $database): ?bool;
}
