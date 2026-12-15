<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Subusers;

use IbisPanel\Actions\Subusers\CreateSubuser;
use IbisPanel\Enum\Permissions;

class StoreSubuserRequest extends SubuserRequest
{
    public function permission(): string
    {
        return Permissions::UserCreate->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateSubuser::rules();
    }
}
