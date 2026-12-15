<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Locations;

use Illuminate\Database\Eloquent\Model;
use IbisPanel\Actions\Locations\CreateLocation;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;
use IbisPanel\Http\Requests\Concerns\ValidatesExtensionFields;
use IbisPanel\Models\Location;

class StoreLocationRequest extends AdminApiRequest
{
    use ValidatesExtensionFields;

    public function permissions(): array
    {
        return [Permissions::AdminLocationsCreate];
    }

    /**
     * Validation rules for creating a location.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateLocation::rules();
    }

    /** Rename fields to be more clear in error messages. */
    public function attributes(): array
    {
        return [
            'short' => 'Location Identifier',
            'long' => 'Location Description',
        ];
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): Model|string
    {
        return Location::class;
    }
}
