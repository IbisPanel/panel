<?php

declare(strict_types=1);

namespace Pterodactyl\Tests\Pest\Integration\Api\Admin\Settings\AppearanceControllerTest;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Pterodactyl\Models\Server;
use Pterodactyl\Services\Appearance\AppearanceSettings;
use Pterodactyl\Tests\Integration\Api\Admin\AdminApiIntegrationTestCase;

uses(AdminApiIntegrationTestCase::class);

test('appearance settings persist and reject invalid values', function (): void {
    $url = '/api/admin/settings/appearance';
    $payload = ['company_name' => 'Ibis Hosting', 'accent' => '#20c7dc', 'default_mode' => 'light', 'card_layout' => 'banner', 'glass' => true, 'banners_enabled' => false];
    $this->putJson($url, $payload)->assertOk()->assertJsonPath('card_layout', 'banner')->assertJsonPath('company_name', 'Ibis Hosting');
    $this->assertDatabaseHas('settings', ['key' => AppearanceSettings::PREFIX.'accent', 'value' => '#20c7dc']);
    $this->putJson($url, [...$payload, 'accent' => 'url(javascript:alert(1))'])->assertUnprocessable();
    $this->putJson($url, [...$payload, 'accent' => '#000000'])->assertUnprocessable();
    $this->putJson($url, [...$payload, 'company_name' => '   '])->assertUnprocessable();
    $this->putJson($url, [...$payload, 'card_layout' => 'unapproved'])->assertUnprocessable();
    $this->postJson($url.'/reset')->assertOk()->assertJsonPath('card_layout', 'compact');
});

test('image uploads are validated, scoped and restorable', function (): void {
    Storage::fake('public');
    $url = '/api/admin/settings/appearance/image';
    $this->getJson('/appearance/manifest.webmanifest')->assertOk()->assertJsonPath('icons.0.src', '/brand/ibis-icon-192.png');
    $this->post($url, ['slot' => 'favicon', 'image' => UploadedFile::fake()->create('code.svg', 1, 'image/svg+xml')], ['Accept' => 'application/json'])->assertUnprocessable();
    $this->post($url, ['slot' => 'favicon', 'image' => UploadedFile::fake()->image('wide.png', 3201, 20)], ['Accept' => 'application/json'])->assertUnprocessable();
    $this->post($url, ['slot' => 'favicon', 'image' => UploadedFile::fake()->image('rect.png', 128, 64)], ['Accept' => 'application/json'])->assertUnprocessable();
    $this->post($url, ['slot' => 'favicon', 'image' => UploadedFile::fake()->image('icon.png', 128, 128)], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('assets.favicon', fn ($url) => str_contains($url, '/appearance/'));
    $path = app(AppearanceSettings::class)->get('favicon');
    Storage::disk('public')->assertExists($path);
    $this->getJson('/appearance/manifest.webmanifest')->assertOk()->assertJsonPath('icons.0.sizes', '128x128');
    $this->deleteJson($url, ['slot' => 'favicon'])->assertOk()->assertJsonPath('assets.favicon', '/brand/ibis-icon-32.png');
    Storage::disk('public')->assertMissing($path);
});

test('server banners override egg and global banners and can be disabled', function (): void {
    Storage::fake('public');
    $server = Server::factory()->withRelationships()->create(['owner_id' => $this->getAdminUser()->id]);
    $url = '/api/admin/settings/appearance/image';
    foreach ([['global_banner', null], ['egg_banner', $server->egg_id], ['server_banner', $server->id]] as [$slot, $id]) {
        $this->post($url, ['slot' => $slot, 'target_id' => $id, 'image' => UploadedFile::fake()->image($slot.'.png', 600, 240)], ['Accept' => 'application/json'])->assertOk();
    }
    $appearance = app(AppearanceSettings::class);
    $this->assertSame(Storage::disk('public')->url($appearance->get('server_banner_'.$server->id)), $appearance->bannerFor($server));
    $this->deleteJson($url, ['slot' => 'server_banner', 'target_id' => $server->id])->assertOk();
    $this->assertSame(Storage::disk('public')->url($appearance->get('egg_banner_'.$server->egg_id)), $appearance->bannerFor($server));
    $this->deleteJson($url, ['slot' => 'egg_banner', 'target_id' => $server->egg_id])->assertOk();
    $this->assertSame(Storage::disk('public')->url($appearance->get('global_banner')), $appearance->bannerFor($server));
    $appearance->put('banners_enabled', '0');
    $this->assertNull($appearance->bannerFor($server));
});

test('non administrators cannot change appearance or upload images', function (): void {
    $this->actingAsNonAdmin();
    $this->getJson('/api/admin/settings/appearance')->assertForbidden();
    $this->putJson('/api/admin/settings/appearance', [])->assertForbidden();
    $this->postJson('/api/admin/settings/appearance/image', [])->assertForbidden();
});
