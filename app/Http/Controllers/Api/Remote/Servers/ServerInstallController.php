<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Remote\Servers;

use IbisPanel\Contracts\Servers\RecordsServerInstallResults;
use IbisPanel\Http\Controllers\Controller;
use IbisPanel\Http\Requests\Api\Remote\InstallationDataRequest;
use IbisPanel\Services\Servers\ServerInstallService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ServerInstallController extends Controller
{
    /**
     * Returns installation information for a server.
     */
    public function index(Request $request, ServerInstallService $install, string $uuid): JsonResponse
    {
        return new JsonResponse($install->info($request, $uuid));
    }

    /**
     * Updates the installation state of a server.
     */
    public function store(InstallationDataRequest $request, RecordsServerInstallResults $installResult, string $uuid): JsonResponse
    {
        $validated = $request->safe();

        $installResult->record($request, $uuid, $validated->boolean('successful'), $validated->boolean('reinstall'));

        return new JsonResponse([], Response::HTTP_NO_CONTENT);
    }
}
