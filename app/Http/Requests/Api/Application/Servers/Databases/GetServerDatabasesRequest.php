<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Servers\Databases;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Services\Acl\Api\AdminAcl;

class GetServerDatabasesRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_SERVER_DATABASES;

    protected int $permission = AdminAcl::READ;
}
