<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Tags;

use IbisPanel\Actions\Tags\CreateTag;
use IbisPanel\Enum\Permissions;
use IbisPanel\Models\Tag;

class UpdateTagRequest extends StoreTagRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminTagsUpdate];
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return $this->writable(CreateTag::rules($this->parameter('tag', Tag::class)));
    }
}
