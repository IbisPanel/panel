<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use IbisPanel\Models\Server;
use Illuminate\Http\Request;

interface RecordsServerInstallResults
{
    public function record(Request $request, string $uuid, bool $successful, bool $reinstall): Server;
}
