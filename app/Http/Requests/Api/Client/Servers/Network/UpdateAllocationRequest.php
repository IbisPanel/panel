<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Client\Servers\Network;

use IbisPanel\Actions\Allocations\CreateAllocations;
use IbisPanel\Contracts\Http\ClientPermissionsRequest;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Client\ClientApiRequest;

class UpdateAllocationRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permissions::AllocationUpdate->value;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'notes' => [...CreateAllocations::NOTES, 'present'],
        ];
    }
}
