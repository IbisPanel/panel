<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Allocations;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Services\Acl\Api\AdminAcl;

class DeleteAllocationRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_ALLOCATIONS;

    protected int $permission = AdminAcl::WRITE;
}
