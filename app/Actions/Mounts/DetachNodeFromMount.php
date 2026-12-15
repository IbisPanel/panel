<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Mounts;

use IbisPanel\Contracts\Mounts\DetachesNodesFromMounts;
use IbisPanel\Models\Mount;
use IbisPanel\Models\Node;

final readonly class DetachNodeFromMount implements DetachesNodesFromMounts
{
    public function detach(Mount $mount, Node $node): void
    {
        $mount->nodes()->detach($node->id);
    }
}
