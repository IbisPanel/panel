<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Mounts;

use IbisPanel\Contracts\Mounts\DeletesMounts;
use IbisPanel\Models\Mount;

final readonly class DeleteMount implements DeletesMounts
{
    public function delete(Mount $mount): void
    {
        $mount->delete();
    }
}
