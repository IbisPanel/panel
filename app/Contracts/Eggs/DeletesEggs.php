<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Exceptions\Service\Egg\HasChildrenException;
use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\Egg;

interface DeletesEggs
{
    /**
     * An egg that servers use, or that other eggs inherit their configuration from, is not
     * deleted.
     *
     * @throws HasActiveServersException
     * @throws HasChildrenException
     */
    public function delete(Egg $egg): void;
}
