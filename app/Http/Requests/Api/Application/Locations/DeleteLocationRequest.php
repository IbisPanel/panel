<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Locations;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Services\Acl\Api\AdminAcl;

class DeleteLocationRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_LOCATIONS;

    protected int $permission = AdminAcl::WRITE;
}
