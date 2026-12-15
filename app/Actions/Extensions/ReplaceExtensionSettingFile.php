<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Extensions;

use IbisPanel\Contracts\Extensions\ReplacesExtensionSettingFiles;
use IbisPanel\Services\Extensions\ExtensionSettingDefinition;
use IbisPanel\Services\Extensions\ExtensionSettingFiles;
use IbisPanel\Services\Extensions\ExtensionSettingsDefinition;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Throwable;

final readonly class ReplaceExtensionSettingFile implements ReplacesExtensionSettingFiles
{
    public function __construct(private ExtensionSettingFiles $files) {}

    public function replace(ExtensionSettingsDefinition $definition, string $input, ?UploadedFile $upload): array
    {
        $field = $definition->fileField($input);
        throw_unless($field instanceof ExtensionSettingDefinition, ValidationException::withMessages(['file' => sprintf('Setting "%s" does not accept a file.', $input)]));

        $extension = $definition->extension();
        $constraints = $field->fileConstraints();
        $name = $upload instanceof UploadedFile ? $this->files->store($extension, $upload, $constraints['mimes'], $constraints['max_kilobytes']) : null;

        try {
            $previous = $definition->replaceFile($input, $name);
        } catch (Throwable $throwable) {
            if ($name !== null) {
                rescue(fn () => $this->files->delete($extension, $name));
            }

            throw $throwable;
        }

        if ($previous !== null) {
            rescue(fn () => $this->files->delete($extension, $previous));
        }

        return $definition->schema();
    }
}
