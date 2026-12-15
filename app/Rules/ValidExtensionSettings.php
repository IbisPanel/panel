<?php

declare(strict_types=1);

namespace IbisPanel\Rules;

use Closure;
use IbisPanel\Services\Extensions\ExtensionSettingValueGuard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use UnexpectedValueException;

final class ValidExtensionSettings implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            ExtensionSettingValueGuard::assertValues($value);
        } catch (UnexpectedValueException $unexpectedValueException) {
            $fail($unexpectedValueException->getMessage());
        }
    }
}
