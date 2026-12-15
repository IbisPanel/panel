<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Application;

use IbisPanel\Http\Controllers\Controller;
use Illuminate\Http\Response;

abstract class ApplicationApiController extends Controller
{
    /**
     * Return an HTTP/204 response for the API.
     */
    protected function returnNoContent(): Response
    {
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}
