import { useEffect, useState } from 'react';
import { Layers, LogOut, Menu, Moon, Sun, UserCog } from 'lucide-react';
import {
    Avatar,
    DropdownMenu,
    Icon,
    NavigationLabel,
    PanelLink,
    SpinnerOverlay,
    Tooltip,
    http,
    httpErrorToHuman,
    toast,
} from '@/sdk';
import {
    Main,
    Navigation,
    NavigationLink,
    Slot,
    View,
    type AppLayoutLink,
    type AppLayoutModel,
    type ViewProps,
} from '@/sdk/theme';
import { chooseAppearanceMode, currentAppearanceMode, panelAppearance, type AppearanceMode } from '../appearance';

const navItemClass = [
    'flex h-full shrink-0 items-center px-3 sm:px-6 no-underline text-muted-foreground cursor-pointer',
    'transition-[background-color,border-color,color,box-shadow] duration-150 hover:bg-popover hover:border-border active:bg-popover/80',
    'hover:text-foreground active:text-foreground',
    'hover:shadow-navigation-active active:shadow-navigation-active',
    'data-[status=active]:shadow-navigation-active',
].join(' ');

const modeLabels = { system: 'System', oled: 'Dark OLED', light: 'Light', legacy: 'Ibis Legacy' } as const;

function LinkIcon({ link, user }: { link: AppLayoutLink; user: AppLayoutModel['user'] }) {
    if (link.id === 'account') {
        return (
            <span className='flex items-center w-5 h-5'>
                <Avatar name={user.uuid} />
            </span>
        );
    }

    return <Icon icon={link.id === 'admin' ? UserCog : Layers} />;
}

/** Only rendered when the theme offers more than one scheme. */
function SchemeMenu({
    model,
    setScheme,
}: {
    model: AppLayoutModel;
    setScheme: NonNullable<AppLayoutModel['setScheme']>;
}) {
    const [mode, setMode] = useState<AppearanceMode>(currentAppearanceMode);
    const [saving, setSaving] = useState(false);
    const appearance = panelAppearance();

    if (appearance.allow_user_override === false) {
        return null;
    }

    return (
        <DropdownMenu
            triggerClassName={navItemClass}
            triggerContent={
                <>
                    <Icon icon={model.scheme === 'light' ? Sun : Moon} aria-hidden />
                    <span className='sr-only'>Color scheme</span>
                </>
            }
        >
            {(appearance.available_modes ?? ['system', 'oled', 'light', 'legacy']).map((choice) => (
                <DropdownMenu.Item
                    key={choice}
                    checked={choice === mode}
                    disabled={saving}
                    onClick={async () => {
                        setSaving(true);
                        try {
                            await http.put('/api/client/account/preferences', { appearance_mode: choice });
                            chooseAppearanceMode(choice, setScheme);
                            setMode(choice);
                        } catch (error) {
                            toast.error(httpErrorToHuman(error));
                        } finally {
                            setSaving(false);
                        }
                    }}
                >
                    {modeLabels[choice]}
                </DropdownMenu.Item>
            ))}
        </DropdownMenu>
    );
}

function NavigationBar({
    model,
    leftMode,
    toggleMenu,
}: {
    model: AppLayoutModel;
    leftMode: boolean;
    toggleMenu: () => void;
}) {
    const appearance = panelAppearance();
    const navLogo = model.scheme === 'light' ? appearance.assets?.nav_logo_light : appearance.assets?.nav_logo;

    return (
        <div className='w-full bg-background shadow-md overflow-x-auto scrollbar-none [&::-webkit-scrollbar]:hidden'>
            <SpinnerOverlay visible={model.signingOut} />
            <div className='mx-auto flex h-14 w-full max-w-panel items-center'>
                {leftMode && (
                    <button
                        type='button'
                        className='ml-3 rounded-md p-2 lg:hidden'
                        aria-label='Open navigation'
                        onClick={toggleMenu}
                    >
                        <Icon icon={Menu} />
                    </button>
                )}
                <div id='logo' className='flex-1 min-w-0'>
                    <PanelLink
                        destination={{ to: '/' }}
                        className='flex items-center gap-2 truncate text-xl sm:text-2xl font-header font-medium px-4 no-underline text-foreground hover:text-accent transition-colors duration-150'
                    >
                        <img
                            src={navLogo ?? '/brand/ibis-icon-192.png'}
                            alt=''
                            className='h-8 w-8 shrink-0 object-contain'
                        />
                        <span className='truncate'>{model.brand.name}</span>
                    </PanelLink>
                </div>
                <div className='flex h-full shrink-0 items-center justify-center'>
                    <Slot name='nav.items.before' />
                    <View name='app.search' className={navItemClass} />
                    {!leftMode &&
                        model.links.map((link) => (
                            <Tooltip key={link.id} placement='bottom' content={link.label}>
                                <PanelLink
                                    destination={link.destination}
                                    exact={link.exact}
                                    className={navItemClass}
                                    aria-label={link.label}
                                >
                                    <LinkIcon link={link} user={model.user} />
                                </PanelLink>
                            </Tooltip>
                        ))}
                    {model.setScheme && <SchemeMenu model={model} setScheme={model.setScheme} />}
                    <Tooltip placement='bottom' content='Sign Out'>
                        <button type='button' aria-label='Sign Out' onClick={model.signOut} className={navItemClass}>
                            <Icon icon={LogOut} />
                        </button>
                    </Tooltip>
                    <Slot name='nav.items.after' />
                </div>
            </div>
        </div>
    );
}

export default function AppLayout({ model, className, children }: ViewProps<'layout.app'>) {
    const leftMode = panelAppearance().navigation_position === 'left' && model.area.kind !== 'admin';
    const [mobileOpen, setMobileOpen] = useState(false);
    const [collapsed, setCollapsed] = useState(false);
    const areaNav = model.area.kind === 'server' || model.area.kind === 'account' ? model.area.nav : null;

    useEffect(() => {
        if (!mobileOpen) {
            return;
        }

        const close = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                setMobileOpen(false);
            }
        };

        window.addEventListener('keydown', close);

        return () => window.removeEventListener('keydown', close);
    }, [mobileOpen]);

    return (
        <div className={className}>
            <NavigationBar model={model} leftMode={leftMode} toggleMenu={() => setMobileOpen((open) => !open)} />
            {leftMode ? (
                <div className='ibis-app-with-sidebar'>
                    {mobileOpen && (
                        <button
                            type='button'
                            className='ibis-sidebar-scrim'
                            aria-label='Close navigation'
                            onClick={() => setMobileOpen(false)}
                        />
                    )}
                    <aside
                        className={`ibis-app-sidebar ${mobileOpen ? 'is-open' : ''} ${collapsed ? 'is-collapsed' : ''}`}
                        aria-label='Panel navigation'
                    >
                        <div className='flex items-center justify-between gap-2 px-3 py-2'>
                            <strong className={collapsed ? 'sr-only' : 'text-sm'}>
                                {model.area.kind === 'server' ? model.area.name : model.brand.name}
                            </strong>
                            <button
                                type='button'
                                className='rounded-md px-2 py-1 text-xs'
                                aria-label={collapsed ? 'Expand sidebar' : 'Collapse sidebar'}
                                onClick={() => setCollapsed((value) => !value)}
                            >
                                {collapsed ? '›' : '‹'}
                            </button>
                        </div>
                        <nav aria-label='Main navigation' className='flex flex-col gap-1 p-2'>
                            {model.links.map((link) => (
                                <PanelLink
                                    key={link.id}
                                    destination={link.destination}
                                    exact={link.exact}
                                    title={link.label}
                                    className='ibis-side-link'
                                    onClick={() => setMobileOpen(false)}
                                >
                                    <LinkIcon link={link} user={model.user} />
                                    <span>{link.label}</span>
                                </PanelLink>
                            ))}
                        </nav>
                        {areaNav && (
                            <nav
                                aria-label='Area navigation'
                                className='flex flex-col gap-1 border-t border-border p-2'
                            >
                                <Navigation items={areaNav.items}>
                                    {(item, state) => (
                                        <NavigationLink
                                            item={item}
                                            key={item.id}
                                            title={item.label}
                                            className='ibis-side-link'
                                            onClick={() => setMobileOpen(false)}
                                        >
                                            <NavigationLabel
                                                label={item.label}
                                                group={item.group}
                                                icon={item.icon}
                                                badge={state.badge}
                                            />
                                        </NavigationLink>
                                    )}
                                </Navigation>
                            </nav>
                        )}
                    </aside>
                    <div className='min-w-0 flex-1'>
                        <Main>{children}</Main>
                    </div>
                </div>
            ) : (
                <Main>{children}</Main>
            )}
        </div>
    );
}
