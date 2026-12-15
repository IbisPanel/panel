<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Mounts;

use IbisPanel\Models\Mount;

interface DeletesMounts
{
    public function delete(Mount $mount): void;
}
