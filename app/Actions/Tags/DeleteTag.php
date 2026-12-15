<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Tags;

use IbisPanel\Contracts\Tags\DeletesTags;
use IbisPanel\Enum\EggSpecificTags;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\Tag;

final readonly class DeleteTag implements DeletesTags
{
    public function delete(Tag $tag): void
    {
        // The cascading pivot cleanup would discard every egg and node assignment of a built-in
        // tag, and recreating the tag later cannot restore them.
        throw_if(EggSpecificTags::isSpecial($tag->slug), DisplayException::class, 'Built-in game tags cannot be deleted.');

        $tag->delete();
    }
}
