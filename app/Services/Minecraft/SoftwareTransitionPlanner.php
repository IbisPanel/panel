<?php

declare(strict_types=1);

namespace Pterodactyl\Services\Minecraft;

use Pterodactyl\Contracts\Files\ListsDirectories;
use Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException;
use Pterodactyl\Models\Server;
use Pterodactyl\Services\Servers\MinecraftContentProfile;

/** Bounded, read-only evidence for a proposed release; never authorizes installation. */
final readonly class SoftwareTransitionPlanner
{
    public function __construct(private SoftwareCatalog $catalog, private MinecraftContentProfile $profiles, private ListsDirectories $directories) {}

    public function plan(Server $server, string $software, string $version, ?int $build): array
    {
        abort_unless(in_array($software, ['vanilla', 'paper', 'fabric'], true), 422, 'Unsupported software.');
        abort_unless(preg_match('/^[0-9][A-Za-z0-9.\-]{0,30}$/D', $version), 422, 'Invalid version.');
        $release = collect($this->catalog->versions($software))->firstWhere('version', $version);
        abort_if($release === null, 422, 'This version is not in the publisher catalog.');

        $artifact = ['kind' => 'server distribution', 'checksum' => null, 'status' => 'unknown'];
        if ($software === 'paper') {
            abort_unless($build !== null, 422, 'Select a Paper build.');
            $match = collect($this->catalog->paperBuilds($version))->firstWhere('build', $build);
            abort_if($match === null, 422, 'This build is not in the publisher catalog.');
            $artifact = ['kind' => 'Paper server jar', 'checksum' => $match['sha256'],
                'status' => $match['sha256'] === null ? 'unknown' : 'published'];
        } else {
            abort_if($build !== null, 422, 'This software does not use a Paper build.');
        }

        $current = $this->profiles->forServer($server);
        $checks = [];
        $root = $this->boundedList($server, '/', $checks);
        $names = array_column($root ?? [], 'name');
        $jarHints = array_values(array_filter($names, fn ($name) => is_string($name) && preg_match('/\.(jar)$/iD', $name)));
        $checks[] = ['area' => 'installed_binary', 'status' => 'unknown',
            'detail' => $root === null ? 'Wings file listing is unavailable.' : 'Jar filenames are hints only; installed software and version have not been verified.',
            'evidence' => array_slice($jarHints, 0, 20)];
        $checks[] = ['area' => 'java', 'status' => 'unknown',
            'detail' => 'The running Java version and selected image compatibility cannot be verified from this read-only plan.'];

        foreach (['plugins', 'mods'] as $folder) {
            if (! in_array($folder, $names, true)) {
                $checks[] = ['area' => $folder, 'status' => 'unknown',
                    'detail' => $root === null ? 'Directory availability is unknown.' : 'No top-level directory was found.'];

                continue;
            }
            $entries = $this->boundedList($server, '/'.$folder, $checks);
            $count = $entries === null ? null : count(array_filter($entries, fn ($entry) => ($entry['file'] ?? false) === true));
            $incompatible = ($folder === 'plugins' && $software !== 'paper') || ($folder === 'mods' && $software !== 'fabric');
            $checks[] = ['area' => $folder, 'status' => $count === null ? 'unknown' : ($count > 0 && $incompatible ? 'blocked' : 'warning'),
                'detail' => $count === null ? 'Contents could not be inspected.' : "$count top-level files found; compatibility and dependencies require manual review.",
                'count' => $count];
        }

        $worlds = array_values(array_filter($names, fn ($name) => is_string($name) && preg_match('/^(world|level)(_[a-z0-9_-]+)?$/iD', $name)));
        $downgrade = $current !== null && version_compare($version, $current['minecraft_version'], '<');
        $checks[] = ['area' => 'world', 'status' => $downgrade ? 'blocked' : 'unknown',
            'detail' => $downgrade ? 'A Minecraft version downgrade may corrupt world data; this plan blocks it.' : 'World format compatibility cannot be proven without reading world metadata.',
            'evidence' => array_slice($worlds, 0, 20)];
        $backup = $server->backups()->where('is_successful', true)->whereNotNull('completed_at')->latest('completed_at')->first();
        $checks[] = ['area' => 'backup', 'status' => $backup === null ? 'warning' : 'unknown',
            'detail' => $backup === null ? 'No completed backup is recorded. A fresh recoverable backup is required before installation.' : 'A completed backup exists, but freshness and coverage must be verified before installation.',
            'latest_completed_at' => $backup?->completed_at?->toAtomString()];
        $checks[] = ['area' => 'installation_path', 'status' => 'blocked',
            'detail' => 'No backup-gated software installer or rollback operation is enabled yet.'];

        return ['current' => $current, 'target' => ['software' => $software, 'version' => $version, 'build' => $build, 'channel' => $release['channel']],
            'artifact' => $artifact, 'checks' => $checks, 'readiness' => 'blocked',
            'message' => 'Read-only preview. No files, server state, EULA, jobs, or settings were changed.'];
    }

    private function boundedList(Server $server, string $path, array &$checks): ?array
    {
        try {
            $entries = $this->directories->list($server, $path);
        } catch (DaemonConnectionException) {
            $checks[] = ['area' => 'wings', 'status' => 'unknown', 'detail' => 'Wings is unavailable for '.$path.'.'];

            return null;
        }
        if (count($entries) > 256) {
            $checks[] = ['area' => 'files', 'status' => 'unknown', 'detail' => 'Directory exceeds the 256-entry inspection limit: '.$path.'.'];

            return null;
        }

        return array_values(array_filter($entries, fn ($entry) => is_array($entry) && ($entry['symlink'] ?? false) !== true));
    }
}
