<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Servers;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Services\Acl\Api\AdminAcl;

class GetExternalServerRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_SERVERS;

    protected int $permission = AdminAcl::READ;
}
