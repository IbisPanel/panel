<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Mounts;

use IbisPanel\Models\Egg;
use IbisPanel\Models\Mount;

interface DetachesEggsFromMounts
{
    public function detach(Mount $mount, Egg $egg): void;
}
