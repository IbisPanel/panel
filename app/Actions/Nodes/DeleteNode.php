<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Nodes;

use IbisPanel\Contracts\Nodes\DeletesNodes;
use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\Node;
use Illuminate\Support\Facades\DB;

final class DeleteNode implements DeletesNodes
{
    public function delete(Node $node): void
    {
        if ($node->servers()->exists()) {
            throw new HasActiveServersException(trans('exceptions.node.servers_attached'));
        }

        DB::transaction(function () use ($node): void {
            // Tag attachments are polymorphic, so no foreign key removes them with the node.
            $node->eggTags()->detach();
            $node->deploymentTags()->detach();
            $node->delete();
        });
    }
}
