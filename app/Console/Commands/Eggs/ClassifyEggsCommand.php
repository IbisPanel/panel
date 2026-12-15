<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Eggs;

use IbisPanel\Models\Egg;
use IbisPanel\Support\EggProvenance;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

#[Description('Identify known IbisPanel Egg definitions and back up affected rows before recording provenance.')]
#[Signature('ibis:egg:classify {--apply : Write provenance for the recognized definitions.}')]
class ClassifyEggsCommand extends Command
{
    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $count = DB::transaction(function () use ($apply): int {
            $query = Egg::query()->where('author', EggProvenance::LEGACY_INSTALLER_AUTHOR)->whereNull('ibispanel_source')->orderBy('id');
            $eggs = ($apply ? $query->lockForUpdate() : $query)->get()
                ->mapWithKeys(fn (Egg $egg): array => EggProvenance::identify($egg) === null ? [] : [$egg->id => $egg]);

            if ($apply && $eggs->isNotEmpty()) {
                $directory = storage_path('app/private/egg-provenance');
                File::ensureDirectoryExists($directory, 0700);
                $backup = $directory.'/'.Str::uuid().'.json';
                $contents = json_encode($eggs->map(fn (Egg $egg): array => $egg->getRawOriginal()), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
                if (File::put($backup, $contents, true) !== mb_strlen($contents, '8bit') || ! chmod($backup, 0600)) {
                    throw new RuntimeException('Could not secure the Egg metadata backup.');
                }

                foreach ($eggs as $egg) {
                    DB::table('eggs')->where('id', $egg->id)->update(['ibispanel_source' => EggProvenance::identify($egg)]);
                }

                $this->info("Backup written to {$backup}");
            }

            return $eggs->count();
        });

        $this->info(($apply ? 'Records updated' : 'Matching unclassified records').": {$count}");

        return self::SUCCESS;
    }
}
