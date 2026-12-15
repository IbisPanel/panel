<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Nodes;

use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\Node;

interface DeletesNodes
{
    /**
     * A node with servers on it is not deleted.
     *
     * @throws HasActiveServersException
     */
    public function delete(Node $node): void;
}
