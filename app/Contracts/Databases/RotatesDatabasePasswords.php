<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Databases;

use IbisPanel\Models\Database;
use Throwable;

interface RotatesDatabasePasswords
{
    /** @throws Throwable */
    public function rotate(Database $database): string;
}
