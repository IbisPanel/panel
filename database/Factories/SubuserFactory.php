<?php

declare(strict_types=1);

namespace Database\Factories;

use IbisPanel\Enum\Permissions;
use IbisPanel\Models\Server;
use IbisPanel\Models\Subuser;
use IbisPanel\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subuser>
 */
class SubuserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Subuser::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'server_id' => Server::factory()->withRelationships(),
            'permissions' => [
                Permissions::WebsocketConnect->value,
            ],
        ];
    }
}
