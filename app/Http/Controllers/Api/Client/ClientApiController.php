<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Client;

use IbisPanel\Http\Concerns\ResolvesRequestContext;
use IbisPanel\Http\Controllers\Api\Application\ApplicationApiController;

abstract class ClientApiController extends ApplicationApiController
{
    use ResolvesRequestContext;
}
