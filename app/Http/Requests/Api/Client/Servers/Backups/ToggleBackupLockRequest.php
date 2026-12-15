<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Backups;

use IbisPanel\Enum\Permissions;

class ToggleBackupLockRequest extends ViewBackupRequest
{
    public function permission(): string
    {
        return Permissions::BackupDelete->value;
    }
}
