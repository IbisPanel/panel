<?php

declare(strict_types=1);

namespace Pterodactyl\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Pterodactyl\Services\Minecraft\MinecraftContentService;

class MinecraftContentInstallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 180;

    public function __construct(public int $contentId, public string $versionId)
    {
        // Use the panel's existing worker queue so installs are processed in normal deployments.
        $this->onQueue('standard');
    }

    public function handle(MinecraftContentService $content): void
    {
        $content->perform($this->contentId, $this->versionId);
    }
}
