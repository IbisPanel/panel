<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Api;

use IbisPanel\Models\ApiKey;

interface DeletesApiKeys
{
    public function delete(ApiKey $key): void;
}
