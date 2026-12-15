<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Integration\Http;

use IbisPanel\Tests\Integration\IntegrationTestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

abstract class HttpTestCase extends IntegrationTestCase
{
    use DatabaseTransactions;
}
