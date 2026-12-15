<?php

declare(strict_types=1);

namespace IbisPanel\Support;

final class ProductLinks
{
    /** @return array<string, string> */
    public static function all(): array
    {
        return array_filter(config('ibispanel.links', []), static function (mixed $url): bool {
            if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
                return false;
            }

            $parts = parse_url($url);
            $host = mb_strtolower($parts['host'] ?? '');
            $path = mb_strtolower(rawurldecode($parts['path'] ?? ''));

            return ($parts['scheme'] ?? null) === 'https'
                && $host !== ''
                && ! isset($parts['user'])
                && ! isset($parts['pass'])
                && $host !== 'pterodactyl.io'
                && ! str_ends_with($host, '.pterodactyl.io')
                && ! (in_array($host, ['github.com', 'discord.gg'], true) && preg_match('#^/(?:sponsors/|orgs/)?pterodactyl(?:/|$)#', $path));
        });
    }
}
