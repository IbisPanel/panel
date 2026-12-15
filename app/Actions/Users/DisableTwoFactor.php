<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Users;

use IbisPanel\Contracts\Users\DisablesTwoFactor;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\User;

final class DisableTwoFactor implements DisablesTwoFactor
{
    public function disable(User $user): void
    {
        $enabled = $user->use_totp;

        $user->forceFill([
            'use_totp' => false,
            'totp_secret' => null,
            'totp_authenticated_at' => null,
        ])->saveOrFail();

        if ($enabled) {
            Activity::event('user:two-factor.delete')->subject($user)->log();
        }
    }
}
