<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Extensions;

use IbisPanel\Contracts\Extensions\SetsExtensionEnabled;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Disable an extension without removing its files or data.')]
#[Signature('ibis:extension:disable {id : The extension identifier.}', aliases: ['p:extension:disable'])]
class DisableCommand extends Command
{
    public function handle(SetsExtensionEnabled $installer): int
    {
        try {
            $installer->setEnabled($this->argument('id'), false);
        } catch (InvalidExtensionException $invalidExtensionException) {
            $this->components->error($invalidExtensionException->getMessage());

            return self::FAILURE;
        }

        $this->components->info(sprintf('Extension "%s" disabled.', $this->argument('id')));

        return self::SUCCESS;
    }
}
