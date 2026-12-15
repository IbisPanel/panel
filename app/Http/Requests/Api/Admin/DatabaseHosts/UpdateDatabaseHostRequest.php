<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\DatabaseHosts;

use IbisPanel\Enum\Permissions;
use IbisPanel\Models\DatabaseHost;

class UpdateDatabaseHostRequest extends StoreDatabaseHostRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminDatabaseHostsUpdate];
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): DatabaseHost
    {
        return $this->parameter('databaseHost', DatabaseHost::class);
    }
}
