<?php

declare(strict_types=1);

namespace IbisPanel\Exceptions\Service\Database;

use IbisPanel\Exceptions\IbisPanelException;

class DatabaseClientFeatureNotEnabledException extends IbisPanelException
{
    public function __construct()
    {
        parent::__construct('Client database creation is not enabled in this Panel.');
    }
}
