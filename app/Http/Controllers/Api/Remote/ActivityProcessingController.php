<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Remote;

use IbisPanel\Contracts\Activity\IngestsActivityLogs;
use IbisPanel\Http\Controllers\Controller;
use IbisPanel\Http\Requests\Api\Remote\ActivityEventRequest;

class ActivityProcessingController extends Controller
{
    public function __invoke(ActivityEventRequest $request, IngestsActivityLogs $ingestion): void
    {
        $ingestion->ingest($request->node(), $request->actionInput());
    }
}
