<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Extensions;

use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class GetExtensionFormsRequest extends AdminApiRequest
{
    /**
     * Root administrators only: listing the forms runs every extension's field authorization.
     */
    public function permissions(): array
    {
        return [];
    }
}
