<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Api;

use IbisPanel\Contracts\Api\CreatesAccountApiKeys;
use IbisPanel\Exceptions\DisplayException;
use IbisPanel\Extensions\Laravel\Sanctum\NewAccessToken;
use IbisPanel\Facades\Activity;
use IbisPanel\Models\User;
use IbisPanel\Validation\Concerns\ValidatesAllowedIps;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

final readonly class CreateAccountApiKey implements CreatesAccountApiKeys
{
    use ValidatesAllowedIps;

    /** @return NormalizedValidationRules */
    public static function rules(): array
    {
        $rules = CreateApiKey::rules();

        return [
            'description' => $rules['memo'],
            'allowed_ips' => $rules['allowed_ips'],
            'allowed_ips.*' => $rules['allowed_ips.*'],
        ];
    }

    public function create(User $user, ?string $description, ?array $allowedIps): NewAccessToken
    {
        $validator = Validator::make(['description' => $description, 'allowed_ips' => $allowedIps], self::rules());
        $validator->after(fn () => self::validateAllowedIps($validator));

        $description = $validator->safe()->string('description')->toString();

        $token = DB::transaction(function () use ($user, $description, $allowedIps): NewAccessToken {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            throw_if($user->apiKeys()->count() >= 25, DisplayException::class, 'You have reached the account limit for number of API keys.');

            return $user->createToken($description, $allowedIps);
        });

        Activity::event('user:api-key.create')
            ->subject($user, $token->accessToken)
            ->property('identifier', $token->accessToken->identifier)
            ->log();

        return $token;
    }
}
