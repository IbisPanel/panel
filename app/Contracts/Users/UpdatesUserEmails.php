<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Users;

use IbisPanel\Models\User;

interface UpdatesUserEmails
{
    /**
     * @return array{user: User, original: string, email: string, changed: bool}
     */
    public function update(User $user, string $email): array;
}
