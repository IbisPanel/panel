<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Extensions;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class UpdateExtensionRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminExtensionsUpdate];
    }
}
