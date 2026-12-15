<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Locations;

use IbisPanel\Contracts\Locations\DeletesLocations;
use IbisPanel\Exceptions\Service\Location\HasActiveNodesException;
use IbisPanel\Models\Location;

final class DeleteLocation implements DeletesLocations
{
    public function delete(Location $location): void
    {
        if ($location->nodes()->exists()) {
            throw new HasActiveNodesException(trans('exceptions.locations.has_nodes'));
        }

        $location->delete();
    }
}
