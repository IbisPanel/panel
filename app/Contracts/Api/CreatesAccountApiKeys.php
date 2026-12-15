<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Api;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Extensions\Laravel\Sanctum\NewAccessToken;
use IbisPanel\Models\User;

interface CreatesAccountApiKeys
{
    /**
     * A user holds at most 25 account keys. The description and the allowed IPs are validated
     * here: the description is required, and each allowed IP must be an IP address or a CIDR
     * range. A key given no allowed IPs can be used from any address.
     *
     * @param  list<string>|null  $allowedIps
     *
     * @throws DisplayException
     */
    public function create(User $user, ?string $description, ?array $allowedIps): NewAccessToken;
}
