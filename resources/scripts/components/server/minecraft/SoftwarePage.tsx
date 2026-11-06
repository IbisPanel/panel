import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import http, { httpErrorToHuman } from '@/api/http';
import { useCurrentServer } from '@/api/server/queries';
import ServerContentBlock from '@/components/elements/ServerContentBlock';

interface Version {
    version: string;
    channel: string;
}
interface Software {
    id: string;
    category: string;
    install_supported: boolean;
    versions: Version[];
}
interface Catalog {
    installed: { software: string; minecraft_version: string; loader_version: string | null } | null;
    catalog: Software[];
    notice: string;
}
interface Build {
    build: number;
    channel: string;
    sha256: string | null;
}

// The page coordinates catalog search, selected releases, and build details.
// eslint-disable-next-line complexity
export default function SoftwarePage() {
    const server = useCurrentServer();
    const uuid = server?.attributes.uuid ?? '';
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState('all');
    const [selected, setSelected] = useState<{ software: string; version: string } | null>(null);
    const catalog = useQuery({
        queryKey: ['minecraft-software', uuid],
        queryFn: async () => (await http.get<Catalog>(`/api/client/servers/${uuid}/minecraft-software`)).data,
        enabled: !!uuid,
        retry: false,
    });
    const builds = useQuery({
        queryKey: ['minecraft-software-builds', uuid, selected?.software, selected?.version],
        queryFn: async () =>
            (
                await http.get<{ builds: Build[] }>(
                    `/api/client/servers/${uuid}/minecraft-software/paper/${selected?.version}/builds`
                )
            ).data.builds,
        enabled: !!uuid && selected?.software === 'paper',
        retry: false,
    });
    const visible =
        catalog.data?.catalog.filter(
            (item) =>
                (category === 'all' || item.category === category) && item.id.includes(search.trim().toLowerCase())
        ) ?? [];

    return (
        <ServerContentBlock title='Software'>
            <div className='space-y-5'>
                <div>
                    <h1 className='text-2xl font-semibold'>Minecraft Software</h1>
                    <p className='text-sm text-muted-foreground'>
                        Publisher release catalog and current administrator-verified profile.
                    </p>
                </div>
                {catalog.isLoading && <p role='status'>Loading published releases…</p>}
                {catalog.error && (
                    <p role='alert' className='text-destructive'>
                        {httpErrorToHuman(catalog.error)}
                    </p>
                )}
                {catalog.data && (
                    <>
                        <section className='rounded-lg border border-border bg-card p-4'>
                            <h2 className='font-semibold'>Current installation record</h2>
                            <p className='mt-2 text-sm'>
                                {catalog.data.installed
                                    ? `${catalog.data.installed.software} · Minecraft ${catalog.data.installed.minecraft_version}${catalog.data.installed.loader_version ? ` · Loader ${catalog.data.installed.loader_version}` : ''}`
                                    : 'No administrator-verified installation profile is recorded.'}
                            </p>
                            <p className='mt-2 text-sm text-muted-foreground'>
                                This record does not prove which binary is on disk.
                            </p>
                        </section>
                        <p className='rounded-lg border border-border bg-card p-3 text-sm'>{catalog.data.notice}</p>
                        <div className='flex flex-wrap gap-3'>
                            <input
                                aria-label='Search software'
                                className='min-h-10 rounded-md border border-border bg-card px-3'
                                value={search}
                                onChange={(event) => setSearch(event.target.value)}
                                placeholder='Search software'
                            />
                            <select
                                aria-label='Software category'
                                className='min-h-10 rounded-md border border-border bg-card px-3'
                                value={category}
                                onChange={(event) => setCategory(event.target.value)}
                            >
                                <option value='all'>All</option>
                                <option value='vanilla'>Vanilla</option>
                                <option value='plugins'>Plugins</option>
                                <option value='mods'>Mods</option>
                            </select>
                        </div>
                        <div className='grid gap-3 md:grid-cols-2 xl:grid-cols-3'>
                            {visible.map((item) => (
                                <section key={item.id} className='rounded-lg border border-border bg-card p-4'>
                                    <h2 className='text-lg font-semibold capitalize'>{item.id}</h2>
                                    <p className='text-sm text-muted-foreground capitalize'>
                                        {item.category} · Published versions
                                    </p>
                                    <select
                                        aria-label={`${item.id} version`}
                                        className='mt-3 w-full rounded-md border border-border bg-background p-2'
                                        value={selected?.software === item.id ? selected.version : ''}
                                        onChange={(event) =>
                                            setSelected({ software: item.id, version: event.target.value })
                                        }
                                    >
                                        <option value=''>Select a version</option>
                                        {item.versions.map((version) => (
                                            <option key={version.version} value={version.version}>
                                                {version.version} · {version.channel}
                                            </option>
                                        ))}
                                    </select>
                                    <p className='mt-3 text-xs text-muted-foreground'>
                                        Install and switch are unavailable until a verified backup and rollback workflow
                                        is ready.
                                    </p>
                                </section>
                            ))}
                        </div>
                        {selected?.software === 'paper' && (
                            <section className='rounded-lg border border-border bg-card p-4'>
                                <h2 className='font-semibold'>Paper {selected.version} builds</h2>
                                {builds.isLoading && <p>Loading builds…</p>}
                                {builds.error && (
                                    <p role='alert' className='text-destructive'>
                                        {httpErrorToHuman(builds.error)}
                                    </p>
                                )}
                                <ul className='mt-2 space-y-1 text-sm'>
                                    {builds.data?.map((build) => (
                                        <li key={build.build}>
                                            Build {build.build} · {build.channel}
                                            {build.sha256 ? ' · SHA-256 published' : ''}
                                        </li>
                                    ))}
                                </ul>
                            </section>
                        )}
                    </>
                )}
            </div>
        </ServerContentBlock>
    );
}
