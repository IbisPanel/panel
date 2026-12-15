<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Mounts;

use IbisPanel\Actions\Mounts\CreateMount;
use IbisPanel\Enum\Permissions;
use IbisPanel\Models\Mount;

class UpdateMountRequest extends StoreMountRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminMountsUpdate];
    }

    /**
     * Validation rules for updating a mount.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateMount::rules($this->parameter('mount', Mount::class));
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): Mount
    {
        return $this->parameter('mount', Mount::class);
    }
}
