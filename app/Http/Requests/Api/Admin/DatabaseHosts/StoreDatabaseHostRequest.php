<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\DatabaseHosts;

use Illuminate\Database\Eloquent\Model;
use IbisPanel\Actions\Databases\CreateDatabaseHost;
use IbisPanel\Enum\Permissions;
use IbisPanel\Http\Requests\Api\Admin\AdminApiRequest;
use IbisPanel\Http\Requests\Concerns\ValidatesExtensionFields;
use IbisPanel\Models\DatabaseHost;

class StoreDatabaseHostRequest extends AdminApiRequest
{
    use ValidatesExtensionFields;

    public function permissions(): array
    {
        return [Permissions::AdminDatabaseHostsCreate];
    }

    /**
     * Validation rules for creating or updating a database host.
     *
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CreateDatabaseHost::rules();
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): Model|string
    {
        return DatabaseHost::class;
    }
}
