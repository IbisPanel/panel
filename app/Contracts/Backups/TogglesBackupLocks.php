<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Backups;

use IbisPanel\Models\Backup;

interface TogglesBackupLocks
{
    public function toggle(Backup $backup): Backup;
}
