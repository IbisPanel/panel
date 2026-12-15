<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Mounts;

use IbisPanel\Contracts\Mounts\DetachesEggsFromMounts;
use IbisPanel\Models\Egg;
use IbisPanel\Models\Mount;

final readonly class DetachEggFromMount implements DetachesEggsFromMounts
{
    public function detach(Mount $mount, Egg $egg): void
    {
        $mount->eggs()->detach($egg->id);
    }
}
