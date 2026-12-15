<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Servers\Databases;

use IbisPanel\Services\Acl\Api\AdminAcl;

class ServerDatabaseWriteRequest extends GetServerDatabasesRequest
{
    protected int $permission = AdminAcl::WRITE;
}
