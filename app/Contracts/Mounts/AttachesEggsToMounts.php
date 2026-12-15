<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Mounts;

use IbisPanel\Models\Mount;

interface AttachesEggsToMounts
{
    /**
     * Eggs already attached stay attached. The ids are validated here; errors are reported under
     * `eggs` and `eggs.N`.
     *
     * @param  list<mixed>  $eggIds  ids of existing eggs, as integers or numeric strings
     */
    public function attach(Mount $mount, array $eggIds): void;
}
