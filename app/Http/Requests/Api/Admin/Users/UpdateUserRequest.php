<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Admin\Users;

use IbisPanel\Actions\Users\CreateUser;
use IbisPanel\Enum\Permissions;
use IbisPanel\Models\User;

class UpdateUserRequest extends StoreUserRequest
{
    public function permissions(): array
    {
        return [Permissions::AdminUsersUpdate];
    }

    /**
     * Validation rules for updating a user.
     *
     * @param  NormalizedValidationRules|null  $rules
     * @return ValidationRules
     */
    public function rules(?array $rules = null): array
    {
        return parent::rules(CreateUser::rules($this->parameter('user', User::class)));
    }

    /**
     * {@inheritdoc}
     */
    protected function extensionFieldsModel(): User
    {
        return $this->parameter('user', User::class);
    }
}
