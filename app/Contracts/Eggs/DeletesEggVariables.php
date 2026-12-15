<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Models\EggVariable;

interface DeletesEggVariables
{
    public function delete(EggVariable $variable): void;
}
