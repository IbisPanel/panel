<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Eggs;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Services\Acl\Api\AdminAcl;

class GetEggsRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_EGGS;

    protected int $permission = AdminAcl::READ;
}
