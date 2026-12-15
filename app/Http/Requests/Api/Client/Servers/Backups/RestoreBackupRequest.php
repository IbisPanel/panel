<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Backups;

use IbisPanel\Actions\Backups\RestoreBackup;
use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class RestoreBackupRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::BackupRestore->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return RestoreBackup::rules();
    }
}
