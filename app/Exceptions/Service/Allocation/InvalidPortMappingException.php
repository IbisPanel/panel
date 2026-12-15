<?php

declare(strict_types=1);

namespace IbisPanel\Exceptions\Service\Allocation;

use IbisPanel\Exceptions\DisplayException;

class InvalidPortMappingException extends DisplayException
{
    /** @param bool|float|int|string|null $port */
    public function __construct(mixed $port)
    {
        parent::__construct(trans('exceptions.allocations.invalid_mapping', ['port' => $port]));
    }
}
