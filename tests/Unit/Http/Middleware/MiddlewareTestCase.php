<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Unit\Http\Middleware;

use IbisPanel\Tests\Assertions\MiddlewareAttributeAssertionsTrait;
use IbisPanel\Tests\TestCase;
use IbisPanel\Tests\Traits\Http\MocksMiddlewareClosure;
use IbisPanel\Tests\Traits\Http\RequestMockHelpers;

abstract class MiddlewareTestCase extends TestCase
{
    use MiddlewareAttributeAssertionsTrait;
    use MocksMiddlewareClosure;
    use RequestMockHelpers;

    /**
     * Setup tests with a mocked request object and normal attributes.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->buildRequestMock();
    }
}
