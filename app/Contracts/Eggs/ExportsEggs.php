<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Models\Egg;
use JsonException;

interface ExportsEggs
{
    /**
     * Return a JSON representation of an egg and its variables.
     *
     * @throws JsonException
     */
    public function export(Egg $egg): string;
}
