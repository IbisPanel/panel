<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application;

use Laravel\Sanctum\TransientToken;
use IbisPanel\Exceptions\IbisPanelException;
use IbisPanel\Http\Requests\Api\ApiRequest;
use IbisPanel\Models\ApiKey;
use IbisPanel\Services\Acl\Api\AdminAcl;

abstract class ApplicationApiRequest extends ApiRequest
{
    /**
     * The resource that should be checked when performing the authorization
     * function for this request.
     */
    protected ?string $resource = null;

    /**
     * The permission level that a given API key should have for accessing
     * the defined $resource during the request cycle.
     */
    protected int $permission = AdminAcl::NONE;

    /**
     * Determine if the current user is authorized to perform
     * the requested action against the API.
     *
     * @throws IbisPanelException
     */
    public function authorize(): bool
    {
        throw_if(($this->resource) === null, IbisPanelException::class, 'An ACL resource must be defined on API requests.');

        $user = $this->user();
        throw_if($user === null, IbisPanelException::class, 'Application API requests require an authenticated user.');

        $token = $user->currentAccessToken();
        if ($token === null || $token instanceof TransientToken) {
            return true;
        }

        if ($token->key_type === ApiKey::TYPE_ACCOUNT) {
            return true;
        }

        return AdminAcl::check($token, $this->resource, $this->permission);
    }

    /**
     * Whether the request may act on root administrators. Sessions and account keys already
     * require one; application keys need write access to every resource.
     */
    protected function canManageAdministrators(): bool
    {
        $token = $this->user()?->currentAccessToken();
        if (! $token instanceof ApiKey || $token->key_type !== ApiKey::TYPE_APPLICATION) {
            return true;
        }

        foreach (AdminAcl::getResourceList() as $resource) {
            if (! AdminAcl::check($token, $resource, AdminAcl::WRITE)) {
                return false;
            }
        }

        return true;
    }
}
