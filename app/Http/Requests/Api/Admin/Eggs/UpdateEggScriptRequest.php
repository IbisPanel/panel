<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Eggs;

use IbisPanel\Actions\Eggs\Scripts\UpdateInstallScript;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;

class UpdateEggScriptRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminEggsUpdate];
    }

    /**
     * Validation rules for updating an egg's install script.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return UpdateInstallScript::rules();
    }
}
