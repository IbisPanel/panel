<?php

declare(strict_types=1);

namespace IbisPanel\Tests\Pest\Unit\ArchTest;

use Illuminate\Auth\AuthManager;
use Illuminate\Console\Command;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Contracts\Events\Dispatcher as EventDispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Connection;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Resources\ConditionallyLoadsAttributes;
use Illuminate\Http\Resources\MergeValue;
use Illuminate\Http\Resources\MissingValue;
use Illuminate\Http\Resources\PotentiallyMissing;
use Illuminate\Notifications\Notification;
use Illuminate\Support\ServiceProvider;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;
use IbisPanel\Exceptions\ApiErrorResponse;
use IbisPanel\Extensions\ExtensionProvider;
use IbisPanel\Http\Requests\Api\Remote\RemoteRequestNode;
use IbisPanel\Http\Resources\Api\Admin\UserResource as AdminUserResource;
use IbisPanel\Http\Resources\Api\Client\UserResource as ClientUserResource;
use IbisPanel\Http\Resources\Api\Concerns\FormatsActivityLogs;
use IbisPanel\Services\Extensions\ExtensionRepository;
use IbisPanel\Services\Tags\TagBackfiller;
use ReflectionClass;
use ReflectionMethod;
use Throwable;

arch()->preset()->php()->ignoring('Rules');

// md5 is Gravatar's address scheme; sha1 is the
// activity log's public identifier. None of them protect anything.
arch()->preset()->security()->ignoring([
    AdminUserResource::class,
    ClientUserResource::class,
    FormatsActivityLogs::class,
    'Rules',
]);

arch('strict types and comparisons everywhere')
    ->expect('IbisPanel')
    ->toUseStrictTypes()
    ->toUseStrictEquality();

arch('no sleeping, debugging, or environment reads outside config')
    ->expect(['sleep', 'usleep', 'dd', 'ddd', 'dump', 'ray', 'exit', 'env'])
    ->not->toBeUsed()
    ->ignoring('IbisPanel\Tests');

// One rule per namespace: Pest silently passes multi-target expect([...]) here.
foreach ([
    'IbisPanel\Actions' => [],
    'IbisPanel\Console' => [],
    'IbisPanel\Http' => [],
    // Deliberate seams: the tags migration hands the backfiller the connection it
    // runs on, and the extension repository resolves during provider boot.
    'IbisPanel\Services' => [TagBackfiller::class, ExtensionRepository::class],
] as $namespace => $seams) {
    arch("{$namespace} uses facades for framework services")
        ->expect($namespace)
        ->not->toUse([
            AuthManager::class,
            PasswordBroker::class,
            Dispatcher::class,
            Repository::class,
            Encrypter::class,
            EventDispatcher::class,
            Connection::class,
            ConnectionInterface::class,
            DatabaseManager::class,
        ])
        ->ignoring($seams);
}

arch('controllers')
    ->expect('IbisPanel\Http\Controllers')
    ->classes()
    ->toHaveSuffix('Controller');

arch('only controllers are named Controller')
    ->expect('IbisPanel')
    ->not->toHaveSuffix('Controller')
    ->ignoring('IbisPanel\Http\Controllers');

arch('form requests are named Request')
    ->expect('IbisPanel\Http\Requests')
    ->classes()
    ->toHaveSuffix('Request')
    ->ignoring(RemoteRequestNode::class);

arch('form requests extend FormRequest')
    ->expect('IbisPanel\Http\Requests')
    ->classes()
    ->toExtend(FormRequest::class)
    ->ignoring(RemoteRequestNode::class);

arch('form requests declare rules')
    ->expect('IbisPanel\Http\Requests')
    ->classes()
    ->toHaveMethod('rules')
    ->ignoring(RemoteRequestNode::class);

arch('form requests live in Http\Requests')
    ->expect('IbisPanel')
    ->not->toExtend(FormRequest::class)
    ->ignoring('IbisPanel\Http\Requests');

arch('middleware')
    ->expect('IbisPanel\Http\Middleware')
    ->classes()
    ->toHaveMethod('handle');

arch('models')
    ->expect('IbisPanel\Models')
    ->classes()
    ->toExtend(Model::class)
    ->ignoring([
        'IbisPanel\Models\Attributes',
        'IbisPanel\Models\Builders',
        'IbisPanel\Models\Filters',
        'IbisPanel\Models\Objects',
        'IbisPanel\Models\Traits',
    ]);

arch('models live in Models')
    ->expect('IbisPanel')
    ->not->toExtend(Model::class)
    ->ignoring('IbisPanel\Models');

arch('exceptions')
    ->expect('IbisPanel\Exceptions')
    ->classes()
    ->toImplement(Throwable::class)
    ->ignoring(ApiErrorResponse::class);

arch('exceptions live in Exceptions')
    ->expect('IbisPanel')
    ->not->toImplement(Throwable::class)
    ->ignoring('IbisPanel\Exceptions');

arch('console commands')
    ->expect('IbisPanel\Console\Commands')
    ->classes()
    ->toHaveSuffix('Command')
    ->toExtend(Command::class)
    ->toHaveMethod('handle');

arch('commands live in Console\Commands')
    ->expect('IbisPanel')
    ->not->toExtend(Command::class)
    ->ignoring('IbisPanel\Console\Commands');

arch('jobs')
    ->expect('IbisPanel\Jobs')
    ->classes()
    ->toImplement(ShouldQueue::class)
    ->toHaveMethod('handle');

arch('notifications')
    ->expect('IbisPanel\Notifications')
    ->classes()
    ->toExtend(Notification::class);

arch('notifications live in Notifications')
    ->expect('IbisPanel')
    ->not->toExtend(Notification::class)
    ->ignoring('IbisPanel\Notifications');

arch('service providers')
    ->expect('IbisPanel\Providers')
    ->classes()
    ->toHaveSuffix('ServiceProvider')
    ->toExtend(ServiceProvider::class);

// ExtensionProvider is the base class every extension's own provider extends.
arch('service providers live in Providers')
    ->expect('IbisPanel')
    ->not->toExtend(ServiceProvider::class)
    ->ignoring(['IbisPanel\Providers', ExtensionProvider::class]);

arch('policies')
    ->expect('IbisPanel\Policies')
    ->classes()
    ->toHaveSuffix('Policy');

arch('enums and traits')
    ->expect('IbisPanel\Enum')
    ->toBeEnums();

arch('traits')
    ->expect('IbisPanel\Traits')
    ->toBeTraits();

// Dropping missing values would also turn arrays with numeric keys into lists, so Laravel's
// conditional attributes are off limits in API resources.
arch('api resources never drop missing values')
    ->expect('IbisPanel\Http\Resources\Api')
    ->not->toUse([MissingValue::class, MergeValue::class, PotentiallyMissing::class]);

test('api resources never use laravel conditional attributes or response wrapping', function (): void {
    // Every helper of ConditionallyLoadsAttributes, plus the ways to wrap or extend the
    // response that resolve() and toResponse() ignore.
    $forbidden = [
        ...array_map(fn (ReflectionMethod $method): string => mb_strtolower($method->getName()), (new ReflectionClass(ConditionallyLoadsAttributes::class))->getMethods()),
        'additional', 'withoutwrapping', 'wrap',
    ];

    $parser = (new ParserFactory)->createForHostVersion();
    $finder = new NodeFinder;
    $root = dirname(__DIR__, 2).'/app/';

    // Static calls are checked across the app: JsonResource::withoutWrapping() is global
    // state that would unwrap the Wings resources, which keep Laravel's `data` wrapper.
    foreach ((new Filesystem)->allFiles($root) as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        $resource = str_starts_with($file->getPathname(), $root.'Http/Resources/Api/');
        $calls = $finder->find($parser->parse($file->getContents()) ?? [], fn (Node $node): bool => match (true) {
            $node instanceof StaticCall => $node->name instanceof Identifier
                && ($node->name->toLowerString() === 'withoutwrapping' || ($resource && in_array($node->name->toLowerString(), $forbidden, true))),
            $node instanceof MethodCall, $node instanceof NullsafeMethodCall => $resource && $node->var instanceof Variable && $node->var->name === 'this'
                && $node->name instanceof Identifier && in_array($node->name->toLowerString(), $forbidden, true),
            default => false,
        });

        expect(array_map(fn (Node $call): int => $call->getStartLine(), $calls))->toBe([], $file->getRelativePathname());
    }
});
