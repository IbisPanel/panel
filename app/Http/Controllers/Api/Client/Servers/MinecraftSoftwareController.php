<?php

declare(strict_types=1);

namespace Pterodactyl\Http\Controllers\Api\Client\Servers;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;
use Pterodactyl\Enum\Permissions;
use Pterodactyl\Http\Controllers\Api\Client\ClientApiController;
use Pterodactyl\Models\Server;
use Pterodactyl\Services\Minecraft\SoftwareCatalog;
use Pterodactyl\Services\Minecraft\SoftwareTransitionPlanner;
use Pterodactyl\Services\Servers\MinecraftContentProfile;
use Pterodactyl\Services\Servers\ServerCapabilities;

#[Group('Client API', 'Endpoints authenticated as a panel user using a client API token.')]
#[Subgroup('Minecraft Software', 'Read verified publisher release metadata for Minecraft Java servers.')]
class MinecraftSoftwareController extends ClientApiController
{
    #[Endpoint('Review Minecraft software change', 'Return bounded read-only compatibility evidence for a selected publisher release.')]
    public function plan(Request $request, Server $server, ServerCapabilities $capabilities, SoftwareTransitionPlanner $planner): JsonResponse
    {
        throw_unless($request->user()->can(Permissions::FileRead->value, $server), AuthorizationException::class);
        $capabilities->require($server, ServerCapabilities::MINECRAFT_JAVA);
        $values = $request->validate([
            'software' => ['required', 'string', 'in:vanilla,paper,fabric'],
            'version' => ['required', 'string', 'regex:/^[0-9][A-Za-z0-9.\-]{0,30}$/D'],
            'build' => ['nullable', 'integer', 'min:1'],
        ]);

        return new JsonResponse($planner->plan($server, $values['software'], $values['version'], isset($values['build']) ? (int) $values['build'] : null));
    }

    #[Endpoint('Minecraft software catalog', 'Read published versions without changing the installed server runtime.')]
    public function index(Request $request, Server $server, ServerCapabilities $capabilities, MinecraftContentProfile $profiles, SoftwareCatalog $catalog): JsonResponse
    {
        throw_unless($request->user()->can(Permissions::FileRead->value, $server), AuthorizationException::class);
        $capabilities->require($server, ServerCapabilities::MINECRAFT_JAVA);

        return new JsonResponse([
            'installed' => $profiles->forServer($server),
            'catalog' => [
                ['id' => 'vanilla', 'category' => 'vanilla', 'install_supported' => false, 'versions' => $catalog->versions('vanilla')],
                ['id' => 'paper', 'category' => 'plugins', 'install_supported' => false, 'versions' => $catalog->versions('paper')],
                ['id' => 'fabric', 'category' => 'mods', 'install_supported' => false, 'versions' => $catalog->versions('fabric')],
            ],
            'notice' => 'Published releases are catalog-only until a backup-gated runtime installer is verified. The installed profile is an administrator attestation.',
        ]);
    }

    #[Endpoint('Paper software builds', 'Read Paper build channels and hashes for a published Minecraft version.')]
    public function builds(Request $request, Server $server, ServerCapabilities $capabilities, SoftwareCatalog $catalog, string $version): JsonResponse
    {
        throw_unless($request->user()->can(Permissions::FileRead->value, $server), AuthorizationException::class);
        $capabilities->require($server, ServerCapabilities::MINECRAFT_JAVA);

        return new JsonResponse(['builds' => $catalog->paperBuilds($version)]);
    }
}
