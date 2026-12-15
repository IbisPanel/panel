<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Users;

use IbisPanel\Contracts\Users\DeletesUsers;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Models\User;

final class DeleteUser implements DeletesUsers
{
    public function delete(User $user): ?bool
    {
        if ($user->servers()->exists()) {
            throw new DisplayException(trans('admin/user.exceptions.user_has_servers'));
        }

        return $user->delete();
    }
}
