<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Eggs\Sharing;

use IbisPanel\Contracts\Eggs\UpdatesEggsFromImports;
use IbisPanel\Data\EggImportData;
use IbisPanel\Data\EggImportVariable;
use IbisPanel\Models\Egg;
use IbisPanel\Models\EggVariable;
use IbisPanel\Models\Tag;
use IbisPanel\Support\EggProvenance;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

final readonly class UpdateEggFromImport implements UpdatesEggsFromImports
{
    public function update(Egg $egg, UploadedFile $file): Egg
    {
        $parsed = EggImportData::fromFile($file);

        return DB::transaction(function () use ($egg, $parsed): Egg {
            $egg->forceFill($parsed->attributes());
            $egg->ibispanel_source = EggProvenance::identify($egg);
            $egg->save();

            foreach ($parsed->variables as $variable) {
                EggVariable::unguarded(function () use ($egg, $variable): void {
                    $egg->variables()->updateOrCreate([
                        'env_variable' => $variable->environmentVariable,
                    ], $variable->attributes());
                });
            }

            $imported = array_map(fn (EggImportVariable $variable): string => $variable->environmentVariable, $parsed->variables);
            $egg->variables()->whereNotIn('env_variable', $imported)->delete();

            if ($parsed->tags !== null) {
                $egg->tags()->sync(Tag::findOrCreateFromSlugs($parsed->tags));
            }

            return $egg->refresh();
        });
    }
}
