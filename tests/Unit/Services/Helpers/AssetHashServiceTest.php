<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Unit\Services\Helpers\AssetHashServiceTest;

use IbisPanel\Services\Helpers\AssetHashService;
use IbisPanel\Tests\TestCase;
use Illuminate\Filesystem\FilesystemManager;

uses(TestCase::class);
test('reads native vite entries for the panel and extension runtime', function () {
    config()->set('ibispanel.assets.use_hash', true);
    $manifest = [AssetHashService::MAIN_ENTRY => ['file' => 'bundle.abc.js', 'integrity' => 'sha384-main', 'css' => ['main.abc.css'], 'cssIntegrity' => ['main.abc.css' => 'sha384-css']], 'resources/scripts/ext-runtime/react.ts' => ['file' => 'ext-runtime.react.abc.js', 'integrity' => 'sha384-react'], 'invalid.ts' => ['file' => false]];
    $root = sys_get_temp_dir().'/ibispanel-asset-hash-'.uniqid();
    mkdir($root.'/assets', 0777, true);
    file_put_contents($root.'/'.AssetHashService::MANIFEST_PATH, json_encode($manifest, JSON_THROW_ON_ERROR));
    try {
        $service = new AssetHashService($this->app->make(FilesystemManager::class), $root);
        expect($service->url(AssetHashService::MAIN_ENTRY))->toBe('/assets/bundle.abc.js');
        $this->assertStringContainsString('href="/assets/main.abc.css"', $service->cssImports(AssetHashService::MAIN_ENTRY));
        $this->assertStringContainsString('integrity="sha384-css"', $service->cssImports(AssetHashService::MAIN_ENTRY));
        $this->assertStringContainsString('src="/assets/bundle.abc.js"', $service->js(AssetHashService::MAIN_ENTRY));
        $this->assertStringContainsString('integrity="sha384-main"', $service->js(AssetHashService::MAIN_ENTRY));
        expect($service->url('invalid.ts'))->toBe('invalid.ts');
        $map = $service->importMap();
        $this->assertStringContainsString('"react":"/assets/ext-runtime.react.abc.js"', $map);
        $this->assertStringContainsString('"/assets/ext-runtime.react.abc.js":"sha384-react"', $map);
        $fixture = new AssetHashService($this->app->make(FilesystemManager::class), base_path('tests/Fixtures'));
        expect($fixture->url(AssetHashService::MAIN_ENTRY))->toBe('/assets/bundle.test.js');
        expect($service->url(AssetHashService::MAIN_ENTRY))->toBe('/assets/bundle.abc.js');
    } finally {
        unlink($root.'/'.AssetHashService::MANIFEST_PATH);
        rmdir($root.'/assets');
        rmdir($root);
    }
});
