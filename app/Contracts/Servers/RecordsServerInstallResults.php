<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Servers;

use Illuminate\Http\Request;
use IbisPanel\Models\Server;

interface RecordsServerInstallResults
{
    public function record(Request $request, string $uuid, bool $successful, bool $reinstall): Server;
}
