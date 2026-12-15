<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Themes;

use IbisPanel\Contracts\Themes\ActivatesThemes;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Make an installed, enabled theme the active theme.')]
#[Signature('ibis:theme:activate {id : The theme identifier, or "classic".}', aliases: ['p:theme:activate'])]
class ActivateCommand extends Command
{
    public function handle(ActivatesThemes $themes): int
    {
        try {
            $themes->activate($this->argument('id'));
        } catch (InvalidExtensionException $invalidExtensionException) {
            $this->components->error($invalidExtensionException->getMessage());

            return self::FAILURE;
        }

        $this->components->info(sprintf('Theme "%s" is now active.', $this->argument('id')));

        return self::SUCCESS;
    }
}
