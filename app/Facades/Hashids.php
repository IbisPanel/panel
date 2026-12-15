<?php

declare(strict_types=1);

namespace IbisPanel\Facades;

use IbisPanel\Contracts\Extensions\HashidsInterface;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string encode(mixed ...$numbers)
 * @method static array<int, int> decode(string $hash)
 * @method static int|string|null decodeFirst(string $encoded, ?string $default = null)
 *
 * @see HashidsInterface
 */
class Hashids extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return HashidsInterface::class;
    }
}
