<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Application\Locations;

use Illuminate\Database\Eloquent\Model;
use IbisPanel\Actions\Locations\CreateLocation;
use IbisPanel\Http\Requests\Api\Application\ApplicationApiRequest;
use IbisPanel\Http\Requests\Concerns\ValidatesExtensionFields;
use IbisPanel\Models\Location;
use IbisPanel\Services\Acl\Api\AdminAcl;

class StoreLocationRequest extends ApplicationApiRequest
{
    use ValidatesExtensionFields;

    protected ?string $resource = AdminAcl::RESOURCE_LOCATIONS;

    protected int $permission = AdminAcl::WRITE;

    /**
     * Rules to validate the request against.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateLocation::rules();
    }

    /**
     * Rename fields to be more clear in error messages.
     */
    public function attributes(): array
    {
        return [
            'long' => 'Location Description',
            'short' => 'Location Identifier',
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
