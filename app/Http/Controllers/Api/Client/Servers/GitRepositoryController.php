<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Client\Servers;

use IbisPanel\Facades\Activity;
use IbisPanel\Http\Controllers\Api\Client\ClientApiController;
use IbisPanel\Http\Requests\Api\Client\Servers\Files\ImportGitRepositoryRequest;
use IbisPanel\Http\Requests\Api\Client\Servers\Files\InspectGitRepositoryRequest;
use IbisPanel\Models\Server;
use IbisPanel\Services\Files\GitHubRepositoryImporter;
use Illuminate\Http\JsonResponse;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response as ScribeResponse;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Client API')]
#[Subgroup('Server Files')]
class GitRepositoryController extends ClientApiController
{
    #[Endpoint('Inspect public GitHub repository', 'Lists branches and the default branch for a public GitHub repository.')]
    #[ScribeResponse(['owner' => 'example', 'repository' => 'demo', 'default_branch' => 'main', 'branches' => [['name' => 'main', 'sha' => '0123456789abcdef0123456789abcdef01234567']]], description: 'Repository metadata returned.')]
    public function inspect(InspectGitRepositoryRequest $request, GitHubRepositoryImporter $importer, Server $server): JsonResponse
    {
        return response()->json($importer->inspect($request->string('url')->toString()));
    }

    #[Endpoint('Import GitHub snapshot', 'Copies a bounded snapshot of a public repository into a new server directory. Does not execute code.')]
    #[ScribeResponse(['commit' => '0123456789abcdef0123456789abcdef01234567', 'files' => 12, 'bytes' => 4096, 'manifest' => ['name' => 'demo'], 'package_lock' => true], description: 'Snapshot imported.')]
    public function import(ImportGitRepositoryRequest $request, GitHubRepositoryImporter $importer, Server $server): JsonResponse
    {
        $destination = $request->string('destination')->toString();
        $result = $importer->import($server, $request->string('url')->toString(), $request->string('branch')->toString(), $destination);
        Activity::event('server:file.git-import')->property('destination', $destination)->property('commit', $result['commit'])->log();

        return response()->json($result);
    }
}
