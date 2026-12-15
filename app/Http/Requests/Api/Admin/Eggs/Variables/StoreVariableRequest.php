<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Eggs\Variables;

use IbisPanel\Actions\Eggs\Variables\CreateEggVariable;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;
use IbisPanel\Models\Egg;

class StoreVariableRequest extends AdminApiRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminEggVariablesCreate];
    }

    /**
     * Validation rules for creating an egg variable.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateEggVariable::rules($this->parameter('egg', Egg::class));
    }
}
