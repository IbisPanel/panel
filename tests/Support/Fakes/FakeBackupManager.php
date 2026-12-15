<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Support\Fakes;

use IbisPanel\Extensions\Backups\BackupManager;
use League\Flysystem\FilesystemAdapter;

class FakeBackupManager extends BackupManager
{
    /** @var list<string|null> */
    public array $adapterCalls = [];

    public function __construct(private FakeS3Filesystem $filesystem) {}

    public function adapter(?string $name = null): FilesystemAdapter
    {
        $this->adapterCalls[] = $name;

        return $this->filesystem;
    }
}
