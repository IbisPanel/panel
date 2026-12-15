<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Mounts;

use Illuminate\Database\Eloquent\Model;
use IbisPanel\Actions\Mounts\CreateMount;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;
use IbisPanel\Http\Requests\Concerns\ValidatesExtensionFields;
use IbisPanel\Models\Mount;

class StoreMountRequest extends AdminApiRequest
{
    use ValidatesExtensionFields;

    public function permissions(): array
    {
        return [Permissions::AdminMountsCreate];
    }

    /**
     * Validation rules for creating a mount.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateMount::rules();
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): Model|string
    {
        return Mount::class;
    }
}
