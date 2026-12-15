<?php

declare(strict_types=1);

namespace IbisPanel\Models\Traits;

use IbisPanel\Facades\Hashids;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasHashid
{
    /**
     * @return Attribute<string, never>
     */
    protected function hashid(): Attribute
    {
        return Attribute::get(fn (): string => Hashids::encode($this->getKey()));
    }
}
