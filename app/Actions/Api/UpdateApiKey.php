<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Api;

use IbisPanel\Contracts\Api\UpdatesApiKeys;
use IbisPanel\Models\ApiKey;
use Illuminate\Support\Facades\Validator;

final readonly class UpdateApiKey implements UpdatesApiKeys
{
    public function update(ApiKey $key, array $input, array $permissions = []): ApiKey
    {
        $attributes = Validator::validate($input, ['memo' => ['sometimes', ...CreateApiKey::rules()['memo']]]);

        $columns = Validator::validate($permissions, CreateApiKey::permissionRules());
        if ($key->key_type === ApiKey::TYPE_APPLICATION) {
            $attributes = [...$attributes, ...$columns];
        }

        $key->forceFill($attributes)->saveOrFail();

        return $key;
    }
}
