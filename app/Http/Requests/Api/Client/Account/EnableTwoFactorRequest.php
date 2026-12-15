<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Account;

use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class EnableTwoFactorRequest extends ClientApiRequest
{
    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string'],
        ];
    }
}
