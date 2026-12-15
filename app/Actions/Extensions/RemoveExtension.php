<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Extensions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use IbisPanel\Contracts\Extensions\RemovesExtensions;
use IbisPanel\Events\Extensions\ExtensionRemoved;
use IbisPanel\Events\Extensions\ExtensionRemoving;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use IbisPanel\Models\Extension;
use IbisPanel\Models\ExtensionSetting;
use IbisPanel\Models\Subuser;
use IbisPanel\Services\Extensions\ExtensionAssetPublisher;
use IbisPanel\Services\Extensions\ExtensionCompatibility;
use IbisPanel\Services\Extensions\ExtensionDirectories;
use IbisPanel\Services\Extensions\ExtensionLock;
use IbisPanel\Services\Extensions\ExtensionManifest;
use IbisPanel\Services\Extensions\ExtensionPermissionRegistry;
use IbisPanel\Services\Extensions\ExtensionRepository;
use IbisPanel\Services\Extensions\ExtensionRuntimeRefresher;
use IbisPanel\Services\Extensions\ExtensionSettingFiles;
use IbisPanel\Services\FilesystemChanges;
use IbisPanel\Services\Themes\ThemeRepository;

final readonly class RemoveExtension implements RemovesExtensions
{
    public function __construct(
        private ExtensionRepository $extensions,
        private ExtensionAssetPublisher $assets,
        private ExtensionCompatibility $compatibility,
        private ExtensionLock $lock,
        private ExtensionRuntimeRefresher $runtime,
        private FilesystemChanges $files,
        private ExtensionSettingFiles $settingFiles,
        private ExtensionDirectories $directories,
        private ThemeRepository $themes,
    ) {}

    public function remove(string $identifier): void
    {
        throw_unless(preg_match(ExtensionManifest::ID_REGEX, $identifier), InvalidExtensionException::class, "Extension id \"{$identifier}\" must match ".ExtensionManifest::ID_REGEX.'.');
        $this->directories->assertWritable();
        $this->lock->run($identifier, fn () => $this->removePackage($identifier));
    }

    private function removePackage(string $identifier): void
    {
        $manifest = $this->extensions->discovered()->get($identifier);
        throw_if($manifest === null, InvalidExtensionException::class, "Extension \"{$identifier}\" is not installed.");
        $this->themes->assertNotActive($identifier);
        $this->compatibility->assertCanDisable($identifier, $this->extensions->enabled());
        Event::dispatch(new ExtensionRemoving($manifest));
        $this->files->run([
            $this->extensions->directory().DIRECTORY_SEPARATOR.$identifier => null,
            $this->assets->publishedPath($identifier) => null,
        ], function () use ($identifier): void {
            DB::transaction(function () use ($identifier): void {
                Extension::query()->where('identifier', $identifier)->delete();
                $this->purgeState($identifier);
            });
        });
        $this->extensions->flushDiscovery();
        DB::afterCommit(function () use ($identifier): void {
            rescue(fn () => $this->settingFiles->purge($identifier));
            rescue(fn () => $this->runtime->refresh());
            rescue(fn () => Event::dispatch(new ExtensionRemoved($identifier)));
        });
    }

    /**
     * Forget what the extension stored outside its own tables: settings (secrets included) in
     * every scope, and the `ext.<id>.*` permissions subusers were granted. Otherwise the next
     * package installed with this id would inherit them.
     */
    private function purgeState(string $identifier): void
    {
        ExtensionSetting::query()->where('extension', $identifier)->delete();

        $prefix = ExtensionPermissionRegistry::group($identifier).'.';
        Subuser::query()->where('permissions', 'like', '%"'.$prefix.'%')->lazyById()->each(function (Subuser $subuser) use ($prefix): void {
            $permissions = array_values(array_filter($subuser->permissions, fn (string $permission): bool => ! str_starts_with($permission, $prefix)));
            if ($permissions !== $subuser->permissions) {
                $subuser->update(['permissions' => $permissions]);
            }
        });
    }
}
