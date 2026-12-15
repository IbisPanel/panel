<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Extensions;

use IbisPanel\Contracts\Extensions\SetsExtensionEnabled;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Enable an installed extension, publishing its assets and running its migrations.')]
#[Signature('ibis:extension:enable {id : The extension identifier.}', aliases: ['p:extension:enable'])]
class EnableCommand extends Command
{
    public function handle(SetsExtensionEnabled $installer): int
    {
        try {
            $installer->setEnabled($this->argument('id'), true);
        } catch (InvalidExtensionException $invalidExtensionException) {
            $this->components->error($invalidExtensionException->getMessage());

            return self::FAILURE;
        }

        $this->components->info(sprintf('Extension "%s" enabled.', $this->argument('id')));

        return self::SUCCESS;
    }
}
