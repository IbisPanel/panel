<?php

declare(strict_types=1);

namespace IbisPanel\Extensions;

use Hashids\Hashids as VendorHashids;
use IbisPanel\Contracts\Extensions\HashidsInterface;
use Illuminate\Support\Arr;

class Hashids extends VendorHashids implements HashidsInterface
{
    public function decodeFirst(string $encoded, ?string $default = null): int|string|null
    {
        $result = $this->decode($encoded);

        return Arr::first($result, null, $default);
    }
}
