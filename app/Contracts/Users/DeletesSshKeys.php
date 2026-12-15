<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Users;

use IbisPanel\Models\UserSSHKey;

interface DeletesSshKeys
{
    public function delete(UserSSHKey $key): void;
}
