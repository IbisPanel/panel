<?php

declare(strict_types=1);

namespace IbisPanel\Support;

use IbisPanel\Models\Egg;

final class EggProvenance
{
    public const string LEGACY_INSTALLER_AUTHOR = 'admin@ibispanel.local';

    private const array DEFINITIONS = [
        'node-http' => [
            'startup' => '/usr/local/bin/node /home/container/index.js',
            'script' => '712385e002fae0a9736b6b5ec1d5d8470abd9116a06dc03f516c105e4d29cfed',
            'images' => ['ibispanel/node-http:24.22.2', 'ibispanel/node-http:24.22.2-startup'],
            'original_author' => 'IbisPanel Software',
        ],
        'node-generic' => [
            'startup' => '/usr/local/bin/ibis-node-launcher',
            'script' => 'bbaa03c06954c9d718791c53987951255e58c828ab2c79f7b69eae70fef4f194',
            'images' => ['ibispanel/node-generic:24.22.2'],
            'original_author' => 'parker@parkervcp.com',
        ],
    ];

    public static function identify(Egg $egg): ?string
    {
        if ($egg->author !== self::LEGACY_INSTALLER_AUTHOR || $egg->copy_script_from !== null || ! $egg->docker_images) {
            return null;
        }

        $script = hash('sha256', mb_trim(str_replace("\r\n", "\n", $egg->script_install ?? '')));
        foreach (self::DEFINITIONS as $id => $definition) {
            if ($egg->startup === $definition['startup'] && $script === $definition['script']
                && array_diff($egg->docker_images, $definition['images']) === []) {
                return $id;
            }
        }

        return null;
    }

    /** @return array{maintainer: ?string, original_author: string, source: string} */
    public static function describe(Egg $egg): array
    {
        $definition = self::identify($egg);

        return [
            'maintainer' => $definition !== null ? 'IbisPanel Software' : null,
            'original_author' => self::DEFINITIONS[$definition ?? $egg->ibispanel_source]['original_author'] ?? $egg->author,
            'source' => match (true) {
                $definition !== null => 'ibispanel',
                isset(self::DEFINITIONS[$egg->ibispanel_source]) => 'ibispanel-derived',
                default => 'external-or-local',
            },
        ];
    }
}
