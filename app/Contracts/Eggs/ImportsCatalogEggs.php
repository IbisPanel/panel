<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Models\Egg;

interface ImportsCatalogEggs
{
    public function import(string $id): Egg;
}
