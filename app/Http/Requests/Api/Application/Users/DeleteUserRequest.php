<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Users;

use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Models\User;
use IbisPanel\Services\Acl\Api\AdminAcl;

class DeleteUserRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_USERS;

    protected int $permission = AdminAcl::WRITE;

    public function authorize(): bool
    {
        return parent::authorize() && (! $this->parameter('user', User::class)->root_admin || $this->canManageAdministrators());
    }
}
