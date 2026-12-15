<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Account;

use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class DeleteSSHKeyRequest extends ClientApiRequest
{
    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'fingerprint' => ['required', 'string'],
        ];
    }
}
