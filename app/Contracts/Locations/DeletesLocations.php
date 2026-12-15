<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Locations;

use IbisPanel\Exceptions\Service\Location\HasActiveNodesException;
use IbisPanel\Models\Location;

interface DeletesLocations
{
    /**
     * A location with nodes assigned to it is not deleted.
     *
     * @throws HasActiveNodesException
     */
    public function delete(Location $location): void;
}
