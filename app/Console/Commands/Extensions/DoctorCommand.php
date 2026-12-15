<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Extensions;

use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use IbisPanel\Services\Extensions\ExtensionAssetPublisher;
use IbisPanel\Services\Extensions\ExtensionCompatibility;
use IbisPanel\Services\Extensions\ExtensionComposerInspector;
use IbisPanel\Services\Extensions\ExtensionIconCatalog;
use IbisPanel\Services\Extensions\ExtensionManifestValidator;
use IbisPanel\Services\Extensions\ExtensionRepository;
use IbisPanel\Services\Themes\ThemeRepository;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Check an extension or theme manifest, compatibility, and built frontend before installation.')]
#[Signature('ibis:extension:doctor {path : Path to an unpacked extension package.}', aliases: ['p:extension:doctor'])]
class DoctorCommand extends Command
{
    public function handle(ExtensionManifestValidator $validator, ExtensionCompatibility $compatibility, ExtensionRepository $extensions, ExtensionAssetPublisher $assets, ExtensionIconCatalog $icons, ExtensionComposerInspector $composer, ThemeRepository $themes): int
    {
        try {
            $manifest = $validator->fromDirectory($this->argument('path'));
            $compatibility->assertCompatible($manifest, $extensions->configuredEnabled());
            $compatibility->assertMigrationsAreUnique($manifest, $extensions->discovered());
            throw_if($reason = $assets->unusableBuildReason($manifest), InvalidExtensionException::class, $reason);
            foreach ($manifest->autoload as $directory) {
                throw_unless(is_dir($manifest->path($directory)), InvalidExtensionException::class, "Autoload directory \"{$directory}\" is missing.");
            }

            if ($manifest->isTheme()) {
                throw_if($problem = $themes->parentBuildProblem($manifest), InvalidExtensionException::class, $problem);
            }
        } catch (InvalidExtensionException $invalidExtensionException) {
            $this->components->error($invalidExtensionException->getMessage());

            return self::FAILURE;
        }

        foreach ($icons->unknownIcons($manifest) as $icon) {
            $this->components->warn("Icon \"{$icon}\" is not a lucide icon this panel ships; the default icon is shown instead.");
        }

        if (($problem = $assets->iconProblem($manifest)) !== null) {
            $this->components->warn($problem.' The extension list shows its initials instead.');
        }

        foreach ($composer->warnings($manifest) as $warning) {
            $this->components->warn($warning);
        }

        $this->components->info("{$manifest->id} v{$manifest->version}: manifest, compatibility, autoload directories, and build passed.");

        return self::SUCCESS;
    }
}
