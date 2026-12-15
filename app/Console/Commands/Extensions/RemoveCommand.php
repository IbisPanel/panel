<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Extensions;

use IbisPanel\Contracts\Extensions\RemovesExtensions;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description("Remove an extension's files, published assets, and install record.")]
#[Signature('ibis:extension:remove {id : The extension identifier.}', aliases: ['p:extension:remove'])]
class RemoveCommand extends Command
{
    public function handle(RemovesExtensions $installer): int
    {
        $id = $this->argument('id');

        if ($this->input->isInteractive() && ! $this->confirm("Remove extension \"{$id}\"? Its files and published assets are deleted.")) {
            return self::SUCCESS;
        }

        try {
            $installer->remove($id);
        } catch (InvalidExtensionException $invalidExtensionException) {
            $this->components->error($invalidExtensionException->getMessage());

            return self::FAILURE;
        }

        $this->components->info(sprintf(
            'Extension "%s" removed. Database tables it created and its settings were left in place.',
            $id,
        ));

        return self::SUCCESS;
    }
}
