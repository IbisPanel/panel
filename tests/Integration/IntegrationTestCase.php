<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Integration;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use IbisPanel\Events\ActivityLogged;
use IbisPanel\Http\Resources\Api\ApiResource;
use IbisPanel\Services\Helpers\AssetHashService;
use IbisPanel\Tests\Assertions\AssertsActivityLogged;
use IbisPanel\Tests\TestCase;
use IbisPanel\Tests\Traits\Integration\CreatesTestModels;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Filesystem\FilesystemManager;
use Illuminate\Support\Facades\Event;

abstract class IntegrationTestCase extends TestCase
{
    use AssertsActivityLogged;
    use CreatesTestModels;

    protected array $connectionsToTransact = ['mysql'];

    protected $defaultHeaders = [
        'Accept' => 'application/json',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Event::fake(ActivityLogged::class);

        // The React shell reads the built Vite manifest; point the asset service at a
        // committed fixture so view rendering does not depend on a frontend build.
        $this->app->bind(AssetHashService::class, fn (Application $app): AssetHashService => new AssetHashService(
            $app->make(FilesystemManager::class),
            base_path('tests/Fixtures'),
        ));
    }

    /**
     * Return an ISO-8601 formatted timestamp to use in the API response.
     */
    protected function formatTimestamp(CarbonInterface|string $timestamp): string
    {
        $value = $timestamp instanceof CarbonInterface
            ? CarbonImmutable::instance($timestamp)
            : CarbonImmutable::createFromFormat(CarbonInterface::DEFAULT_TO_STRING_FORMAT, $timestamp);

        return $value->setTimezone(ApiResource::RESPONSE_TIMEZONE)->toAtomString();
    }
}
