<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Integration\Http;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use IbisPanel\Tests\Integration\IntegrationTestCase;

abstract class HttpTestCase extends IntegrationTestCase
{
    use DatabaseTransactions;
}
