<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Users;

use IbisPanel\Contracts\Users\DeletesSshKeys;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\UserSSHKey;

final readonly class DeleteSshKey implements DeletesSshKeys
{
    public function delete(UserSSHKey $key): void
    {
        $key->delete();

        Activity::event('user:ssh-key.delete')->subject($key->user, $key)->property('fingerprint', $key->fingerprint)->log();
    }
}
