<?php

declare(strict_types=1);

namespace Pterodactyl\Services\Minecraft;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;

/** Read-only, cached release metadata from the software publishers. */
final class SoftwareCatalog
{
    private const string USER_AGENT = 'IbisPanel/1.0 (https://github.com/IbisPanel)';

    /** @return list<array{version: string, channel: string}> */
    public function versions(string $software): array
    {
        abort_unless(in_array($software, ['vanilla', 'paper', 'fabric'], true), 422, 'No verified catalog is configured for this software.');

        return Cache::remember('minecraft:software:versions:'.$software, 900, function () use ($software): array {
            $url = match ($software) {
                'vanilla' => 'https://piston-meta.mojang.com/mc/game/version_manifest_v2.json',
                'paper' => 'https://fill.papermc.io/v3/projects/paper',
                'fabric' => 'https://meta.fabricmc.net/v2/versions/game',
            };
            $data = $this->get($url);

            if ($software === 'paper') {
                $groups = $data['versions'] ?? [];
                abort_unless(is_array($groups), 502, 'Paper returned an invalid version catalog.');
                $versions = [];
                foreach ($groups as $group) {
                    foreach (is_array($group) ? $group : [] as $version) {
                        if (is_string($version) && preg_match('/^[0-9][A-Za-z0-9.\-]{0,30}$/D', $version)) {
                            $versions[] = ['version' => $version, 'channel' => 'builds available'];
                        }
                    }
                }

                return array_slice($versions, 0, 100);
            }

            $entries = $software === 'vanilla' ? ($data['versions'] ?? []) : $data;
            abort_unless(is_array($entries), 502, 'The publisher returned an invalid version catalog.');

            $versions = [];
            foreach ($entries as $entry) {
                if (! is_array($entry)) {
                    continue;
                }
                $version = $software === 'vanilla' ? ($entry['id'] ?? null) : ($entry['version'] ?? null);
                if (! is_string($version) || ! preg_match('/^[0-9][A-Za-z0-9.\-]{0,30}$/D', $version)) {
                    continue;
                }
                $versions[] = ['version' => $version, 'channel' => $software === 'vanilla'
                    ? (($entry['type'] ?? '') === 'release' ? 'stable' : 'experimental')
                    : (($entry['stable'] ?? false) === true ? 'stable' : 'experimental')];
            }

            return array_slice($versions, 0, 100);
        });
    }

    /** @return list<array{build: int, channel: string, sha256: ?string}> */
    public function paperBuilds(string $version): array
    {
        abort_unless(preg_match('/^[0-9][A-Za-z0-9.\-]{0,30}$/D', $version), 422, 'Invalid Minecraft version.');

        return Cache::remember('minecraft:software:paper:'.hash('sha256', $version), 300, function () use ($version): array {
            $data = $this->get('https://fill.papermc.io/v3/projects/paper/versions/'.$version.'/builds');
            $builds = [];
            foreach ($data as $entry) {
                if (! is_array($entry) || ! is_int($entry['id'] ?? null)) {
                    continue;
                }
                $hash = $entry['downloads']['server:default']['checksums']['sha256'] ?? null;
                $builds[] = ['build' => $entry['id'], 'channel' => ($entry['channel'] ?? '') === 'STABLE' ? 'stable' : 'experimental',
                    'sha256' => is_string($hash) && preg_match('/^[a-f0-9]{64}$/D', $hash) ? $hash : null];
            }

            return array_slice($builds, 0, 100);
        });
    }

    private function get(string $url): array
    {
        try {
            $response = Http::acceptJson()->withHeaders(['User-Agent' => self::USER_AGENT])
                ->connectTimeout(5)->timeout(15)->withoutRedirecting()->get($url);
        } catch (ConnectionException $e) {
            throw new HttpException(502, 'The software publisher could not be reached.', $e);
        }
        if ($response->status() === 429) {
            throw new HttpException(503, 'The software publisher is rate limiting requests.');
        }
        abort_unless($response->successful(), 502, 'The software publisher is unavailable.');
        $data = $response->json();
        abort_unless(is_array($data), 502, 'The software publisher returned invalid data.');

        return $data;
    }
}
