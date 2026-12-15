<?php

declare(strict_types=1);

namespace IbisPanel\Exceptions\Service\Allocation;

use IbisPanel\Exceptions\DisplayException;

class TooManyPortsInRangeException extends DisplayException
{
    /**
     * TooManyPortsInRangeException constructor.
     */
    public function __construct()
    {
        parent::__construct(trans('exceptions.allocations.too_many_ports'));
    }
}
