<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Users;

use IbisPanel\Models\User;

interface DisablesTwoFactor
{
    public function disable(User $user): void;
}
