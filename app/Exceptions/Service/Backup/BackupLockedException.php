<?php

declare(strict_types=1);

namespace IbisPanel\Exceptions\Service\Backup;

use IbisPanel\Exceptions\DisplayException;

class BackupLockedException extends DisplayException
{
    public function __construct()
    {
        parent::__construct('Cannot delete a backup that is marked as locked.');
    }
}
