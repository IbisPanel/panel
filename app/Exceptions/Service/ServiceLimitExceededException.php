<?php

declare(strict_types=1);

namespace IbisPanel\Exceptions\Service;

use IbisPanel\Exceptions\DisplayException;

/**
 * Exception thrown when something goes over a defined limit, such as allocated
 * ports, tasks, databases, etc.
 */
class ServiceLimitExceededException extends DisplayException {}
