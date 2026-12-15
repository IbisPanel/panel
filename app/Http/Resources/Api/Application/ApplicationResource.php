<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api\Application;

use Illuminate\Database\Eloquent\Model;
use IbisPanel\Data\ServerState;
use IbisPanel\Exceptions\Resource\InvalidResourceLevelException;
use IbisPanel\Http\Resources\Api\ApiResource;
use IbisPanel\Models\ApiKey;
use IbisPanel\Services\Acl\Api\AdminAcl;

/**
 * @template TResource of Model|ServerState|array<mixed>
 *
 * @extends ApiResource<TResource>
 */
abstract class ApplicationResource extends ApiResource
{
    /** @var string|null */
    public static $wrap;

    protected function authorize(string $ability): bool
    {
        $allowed = [ApiKey::TYPE_ACCOUNT, ApiKey::TYPE_APPLICATION];

        $token = $this->request()->user()?->currentAccessToken();
        if (! $token instanceof ApiKey || ! in_array($token->key_type, $allowed)) {
            return false;
        }

        // If this is not a deprecated application token type we can only check that
        // the user is a root admin at the moment. In a future release we'll be rolling
        // out more specific permissions for keys.
        if ($token->key_type === ApiKey::TYPE_ACCOUNT) {
            return $this->request()->user()->root_admin;
        }

        return AdminAcl::check($token, $ability);
    }

    /**
     * @template TNested of ApiResource<*>
     *
     * @param  class-string<TNested>  $resource
     * @param  Model|ServerState|array<mixed>  $data
     * @return TNested
     *
     * @throws InvalidResourceLevelException
     */
    protected function makeResource(string $resource, Model|ServerState|array $data): ApiResource
    {
        throw_unless(is_subclass_of($resource, self::class), InvalidResourceLevelException::class, "Resource [$resource] must extend ".self::class.'.');

        return parent::makeResource($resource, $data);
    }
}
