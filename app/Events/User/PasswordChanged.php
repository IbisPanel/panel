<?php

declare(strict_types=1);

namespace IbisPanel\Events\User;

use IbisPanel\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class PasswordChanged
{
    use Dispatchable;

    public function __construct(public User $user) {}
}
