<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Users;

use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\User;

interface DeletesUsers
{
    /**
     * A user who owns servers is not deleted.
     *
     * @throws DisplayException
     */
    public function delete(User $user): ?bool;
}
