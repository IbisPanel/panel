<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Eggs\Variables;

use IbisPanel\Contracts\Eggs\DeletesEggVariables;
use IbisPanel\Models\EggVariable;

final readonly class DeleteEggVariable implements DeletesEggVariables
{
    public function delete(EggVariable $variable): void
    {
        $variable->delete();
    }
}
