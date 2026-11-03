import { Server as ServerIcon } from 'lucide-react';
import { cn, countryName, CountryFlag, ListRow } from '@/sdk';
import { Slot, type ViewProps } from '@/sdk/theme';

export default function ServerCardIdentity({ model, server, className }: ViewProps<'dashboard.serverCard.identity'>) {
    return (
        <div className={cn('flex items-center col-span-12 sm:col-span-5 lg:col-span-6', className)}>
            <ListRow.Icon className='mr-4'>
                <ServerIcon size='1em' className='inline-block' />
            </ListRow.Icon>
            <div>
                <ListRow.Title>{model.name}</ListRow.Title>
                {!!model.description && <ListRow.Description>{model.description}</ListRow.Description>}
                {server.attributes.region && (
                    <p className='text-xs text-muted-foreground'>
                        <CountryFlag code={server.attributes.region.country_code} />{' '}
                        {[
                            server.attributes.region.country_code && countryName(server.attributes.region.country_code),
                            server.attributes.region.name,
                            server.attributes.region.label,
                        ]
                            .filter(Boolean)
                            .join(' · ')}
                    </p>
                )}
            </div>
            <Slot name='dashboard.serverRow.name.after' data={server} />
        </div>
    );
}
