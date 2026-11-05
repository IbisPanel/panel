import { Clock3, Copy, Globe2, Server } from 'lucide-react';
import { Alert, CopyOnClick, countryName, CountryFlag, ServerContentBlock } from '@/sdk';
import { Slot, View, type ServerConsoleModel, type ViewProps } from '@/sdk/theme';

const notices = {
    maintenance: 'The node of this server is currently under maintenance and all actions are unavailable.',
    installing: 'This server is currently running its installation process and most actions are unavailable.',
    transferring: 'This server is currently being transferred to another node and all actions are unavailable.',
} satisfies Record<NonNullable<ServerConsoleModel['notice']>, string>;

export default function ConsolePage({ model, className }: ViewProps<'page.server.console'>) {
    const status = model.state === null ? 'Connecting' : model.state.charAt(0).toUpperCase() + model.state.slice(1);
    const uptimeMinutes = Math.floor(model.uptime / 60_000);

    return (
        <ServerContentBlock className={className}>
            {model.notice && (
                <Alert type='warning' className='mb-4'>
                    {notices[model.notice]}
                </Alert>
            )}
            <Slot name='server.console.before' data={model.server} />
            <div className='ibis-console-identity mb-4 flex flex-wrap items-center gap-3 rounded-lg border border-border bg-card p-3 sm:gap-4 sm:p-4'>
                <div className='flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-primary/10 text-primary'>
                    <Server size={22} aria-hidden />
                </div>
                <div className='min-w-0 flex-1'>
                    <div className='flex flex-wrap items-center gap-2'>
                        <h1 className='min-w-0 truncate font-header text-xl font-semibold text-foreground sm:text-2xl'>
                            {model.name}
                        </h1>
                        <span
                            className='ibis-console-status rounded-full border px-2 py-0.5 text-xs'
                            data-state={model.state ?? 'connecting'}
                            role='status'
                        >
                            {status}
                        </span>
                    </div>
                    {model.description && (
                        <p className='mt-1 line-clamp-1 text-sm text-muted-foreground'>{model.description}</p>
                    )}
                    <div className='mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground'>
                        {model.address && (
                            <CopyOnClick text={model.address}>
                                <span
                                    className='inline-flex max-w-full cursor-copy items-center gap-1'
                                    title={`Copy ${model.address}`}
                                >
                                    <span className='truncate'>{model.address}</span>
                                    <Copy size={12} aria-hidden />
                                </span>
                            </CopyOnClick>
                        )}
                        {model.region && (
                            <span className='inline-flex items-center gap-1'>
                                <Globe2 size={12} aria-hidden />
                                <CountryFlag code={model.region.country_code} />
                                {model.region.country_code ? countryName(model.region.country_code) : model.region.name}
                                {model.region.name && ` · ${model.region.name}`}
                            </span>
                        )}
                        {model.state === 'running' && uptimeMinutes > 0 && (
                            <span className='inline-flex items-center gap-1'>
                                <Clock3 size={12} aria-hidden /> Up {Math.floor(uptimeMinutes / 60)}h{' '}
                                {uptimeMinutes % 60}m
                            </span>
                        )}
                    </div>
                </div>
                <div className='w-full sm:w-auto'>
                    <View name='server.power' />
                </div>
            </div>
            <View name='server.stats' className='mb-4' />
            <div className='ibis-console-body mb-4'>
                <div className='ibis-console-panel min-w-0 overflow-hidden rounded-lg border border-border bg-card'>
                    <div className='ibis-console-title border-b border-border px-4 py-2.5 text-sm font-semibold text-foreground'>
                        Live console
                    </div>
                    <View name='server.terminal' />
                </div>
                <View name='server.graphs' />
            </div>
            <Slot name='server.console.after' data={model.server} />
            {model.features.map((name) => (
                <View key={name} name={name} />
            ))}
        </ServerContentBlock>
    );
}
