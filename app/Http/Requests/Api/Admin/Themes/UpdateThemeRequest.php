<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Themes;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class UpdateThemeRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminThemesUpdate];
    }
}
