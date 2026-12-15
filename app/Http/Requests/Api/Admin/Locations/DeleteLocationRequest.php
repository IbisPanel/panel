<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Locations;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DeleteLocationRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminLocationsDelete];
    }
}
