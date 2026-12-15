<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Users;

use IbisPanel\Exceptions\Service\User\TwoFactorAuthenticationTokenInvalid;
use IbisPanel\Models\User;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use Throwable;

interface TogglesTwoFactor
{
    /**
     * The token must be valid.
     *
     * @return list<string> The plaintext recovery tokens generated for the account,
     *                      empty when 2FA is being turned off.
     *
     * @throws Throwable
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws InvalidCharactersException
     * @throws SecretKeyTooShortException
     * @throws TwoFactorAuthenticationTokenInvalid
     */
    public function toggle(User $user, string $token, ?bool $toggleState = null): array;
}
