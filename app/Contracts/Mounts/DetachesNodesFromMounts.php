<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Mounts;

use IbisPanel\Models\Mount;
use IbisPanel\Models\Node;

interface DetachesNodesFromMounts
{
    public function detach(Mount $mount, Node $node): void;
}
