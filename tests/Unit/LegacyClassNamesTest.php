<?php

declare(strict_types=1);

use IbisPanel\Exceptions\IbisPanelException;
use IbisPanel\Jobs\MinecraftContentInstallJob;
use IbisPanel\Models\Server;

it('deserializes an existing queued content job under the new namespace', function (): void {
    $legacy = 'Pterodactyl\\Jobs\\MinecraftContentInstallJob';
    $job = (new ReflectionClass(MinecraftContentInstallJob::class))->newInstanceWithoutConstructor();
    $job->contentId = 42;
    $job->versionId = 'fixture';

    $newHeader = sprintf('O:%d:"%s"', mb_strlen(MinecraftContentInstallJob::class), MinecraftContentInstallJob::class);
    $oldHeader = sprintf('O:%d:"%s"', mb_strlen($legacy), $legacy);
    $payload = str_replace($newHeader, $oldHeader, serialize($job));
    expect($payload)->toStartWith($oldHeader);

    $restored = unserialize($payload);
    expect($restored)->toBeInstanceOf(MinecraftContentInstallJob::class)
        ->and($restored->contentId)->toBe(42)
        ->and($restored->operationId)->toBeNull();
});

it('resolves persisted model names and renamed exception types', function (): void {
    expect((new ReflectionClass('Pterodactyl\\Models\\Server'))->getName())->toBe(Server::class)
        ->and((new ReflectionClass('Pterodactyl\\Exceptions\\PterodactylException'))->getName())->toBe(IbisPanelException::class);
});
