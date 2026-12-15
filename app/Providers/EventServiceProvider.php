<?php

declare(strict_types=1);

namespace IbisPanel\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use IbisPanel\Events\Server\Installed as ServerInstalledEvent;
use IbisPanel\Listeners\AuthenticationListener;
use IbisPanel\Listeners\RevocationListener;
use IbisPanel\Listeners\TwoFactorListener;
use IbisPanel\Models\Server;
use IbisPanel\Models\Subuser;
use IbisPanel\Models\User;
use IbisPanel\Notifications\ServerInstalled as ServerInstalledNotification;
use IbisPanel\Observers\ServerObserver;
use IbisPanel\Observers\SubuserObserver;
use IbisPanel\Observers\UserObserver;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     */
    protected $listen = [
        ServerInstalledEvent::class => [ServerInstalledNotification::class],
    ];

    /**
     * The event subscribers to register.
     *
     * @var list<class-string>
     */
    protected $subscribe = [
        AuthenticationListener::class,
        RevocationListener::class,
        TwoFactorListener::class,
    ];

    protected static $shouldDiscoverEvents = false;

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();

        User::observe(UserObserver::class);
        Server::observe(ServerObserver::class);
        Subuser::observe(SubuserObserver::class);
    }
}
