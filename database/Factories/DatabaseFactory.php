<?php

declare(strict_types=1);

namespace Database\Factories;

use IbisPanel\Models\Database;
use IbisPanel\Models\DatabaseHost;
use IbisPanel\Models\Server;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @extends Factory<Database>
 */
class DatabaseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Database::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        static $password;

        return [
            'server_id' => Server::factory()->withRelationships(),
            'database_host_id' => DatabaseHost::factory(),
            'database' => Str::random(10),
            'username' => Str::random(10),
            'remote' => '%',
            'password' => $password ?: encrypt('test123'),
            'created_at' => Date::now(),
            'updated_at' => Date::now(),
        ];
    }

    public function withServerAndHost(): self
    {
        return $this->state(fn (): array => [
            'server_id' => Server::factory()->withRelationships()->create()->id,
            'database_host_id' => DatabaseHost::factory()->create()->id,
        ]);
    }
}
