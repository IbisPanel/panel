<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Eggs\Variables;

use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class DeleteVariableRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminEggVariablesDelete];
    }
}
