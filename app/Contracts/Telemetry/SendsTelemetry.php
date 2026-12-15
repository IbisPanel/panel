<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Telemetry;

interface SendsTelemetry
{
    public function send(): void;
}
