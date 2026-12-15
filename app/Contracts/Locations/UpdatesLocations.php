<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Locations;

use IbisPanel\Models\Location;

interface UpdatesLocations
{
    /**
     * The input is validated here. Extension field values go under `extensions` as
     * ValidatedExtensionValues.
     *
     * @param  array<string, mixed>  $input  short and long
     */
    public function update(Location $location, array $input): Location;
}
