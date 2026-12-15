<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Unit\Http\Middleware\LanguageMiddlewareTest;

use IbisPanel\Http\Middleware\LanguageMiddleware;
use IbisPanel\Models\User;

uses(\IbisPanel\Tests\Unit\Http\Middleware\MiddlewareTestCase::class);
test('language is set for guest', function () {
    $this->setRequestUserModel(null);
    getMiddleware()->handle($this->request, $this->getClosureAssertions());
    expect($this->app->getLocale())->toBe('en');
});
test('language is set with authenticated user', function () {
    $user = User::factory()->make(['language' => 'hi']);
    $this->setRequestUserModel($user);
    getMiddleware()->handle($this->request, $this->getClosureAssertions());
    expect($this->app->getLocale())->toBe('hi');
});
test('disabled user language falls back to the provider default', function () {
    $user = User::factory()->make(['language' => 'de']);
    $this->setRequestUserModel($user);
    getMiddleware()->handle($this->request, $this->getClosureAssertions());
    expect($this->app->getLocale())->toBe('en');
});
/**
 * Return an instance of the middleware using the real application.
 */
function getMiddleware(): LanguageMiddleware
{
    return app(LanguageMiddleware::class);
}
