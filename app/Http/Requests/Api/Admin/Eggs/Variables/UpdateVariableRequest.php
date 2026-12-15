<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Eggs\Variables;

use IbisPanel\Actions\Eggs\Variables\CreateEggVariable;
use IbisPanel\Enum\Permissions;
use IbisPanel\Models\Egg;
use IbisPanel\Models\EggVariable;

class UpdateVariableRequest extends StoreVariableRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminEggVariablesUpdate];
    }

    /**
     * Validation rules for updating an egg variable, which keeps its own environment
     * variable name without a uniqueness clash.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateEggVariable::rules($this->parameter('egg', Egg::class), $this->parameter('variable', EggVariable::class));
    }
}
