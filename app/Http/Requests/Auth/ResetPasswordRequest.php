<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use IbisPanel\Actions\Users\CreateUser;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', ...CreateUser::passwordRules()],
        ];
    }
}
