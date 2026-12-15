<?php

declare(strict_types=1);

namespace IbisPanel\Events\User;

use Illuminate\Foundation\Events\Dispatchable;
use IbisPanel\Models\User;

final readonly class PasswordChanged
{
    use Dispatchable;

    public function __construct(public User $user) {}
}
