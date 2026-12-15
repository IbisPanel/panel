<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Themes;

use IbisPanel\Services\Themes\ThemeRepository;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Make the built-in classic theme active again.')]
#[Signature('ibis:theme:reset', aliases: ['p:theme:reset'])]
class ResetCommand extends Command
{
    public function handle(ThemeRepository $themes): int
    {
        $themes->setActive(ThemeRepository::CLASSIC);

        $this->components->info('The panel is back on the classic theme.');

        return self::SUCCESS;
    }
}
