<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Client\Servers;

use IbisPanel\Contracts\Servers\SendsServerPower;
use IbisPanel\Http\Controllers\Api\Client\ClientApiController;
use IbisPanel\Http\Requests\Api\Client\Servers\SendPowerRequest;
use IbisPanel\Models\Server;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response as ScribeResponse;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Client API', 'Endpoints authenticated as a panel user using a client API token.')]
#[Subgroup('Server Overview', 'Inspect and control an accessible server.')]
class PowerController extends ClientApiController
{
    /**
     * Send a power action to a server.
     */
    #[Endpoint('Send power action', 'Sends a power signal to the server through Wings.')]
    #[ScribeResponse(status: 204, description: 'Power signal accepted by Wings.')]
    public function index(SendPowerRequest $request, SendsServerPower $power, Server $server): Response
    {
        $signal = $request->string('signal')->toString();
        $power->send($server, $signal);

        return $this->returnNoContent();
    }
}
