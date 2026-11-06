import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import http, { httpErrorToHuman } from '@/api/http';
import { useCurrentServer } from '@/api/server/queries';
import ServerContentBlock from '@/components/elements/ServerContentBlock';
import { Dialog } from '@/components/elements/dialog';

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
interface Plan {
    current: Catalog['installed'];
    target: { software: string; version: string; build: number | null; channel: string };
    artifact: { kind: string; checksum: string | null; status: string };
    checks: { area: string; status: string; detail: string; count?: number | null }[];
    readiness: string;
    message: string;
}

// The page coordinates catalog search, selected releases, and build details.
// eslint-disable-next-line complexity
export default function SoftwarePage() {
    const server = useCurrentServer();
    const uuid = server?.attributes.uuid ?? '';
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState('all');
    const [selected, setSelected] = useState<{ software: string; version: string } | null>(null);
    const [build, setBuild] = useState<number | null>(null);
    const [plan, setPlan] = useState<Plan | null>(null);
    const [reviewError, setReviewError] = useState<string | null>(null);
    const [reviewing, setReviewing] = useState(false);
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
    const review = async () => {
        if (!selected || reviewing) {
            return;
        }

        setReviewing(true);
        setReviewError(null);
        try {
            const response = await http.post<Plan>(`/api/client/servers/${uuid}/minecraft-software/plan`, {
                ...selected,
                build: selected.software === 'paper' ? build : null,
            });

            setPlan(response.data);
        } catch (error) {
            setReviewError(httpErrorToHuman(error));
        } finally {
            setReviewing(false);
        }
    };

    return (
        <ServerContentBlock title='Software'>
            <div className='space-y-5'>
                <div>
                    <h1 className='text-2xl font-semibold'>Minecraft Software</h1>
                    <p className='text-sm text-muted-foreground'>
                        Publisher release catalog and current administrator-attested profile.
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
                                        onChange={(event) => {
                                            setSelected(
                                                event.target.value
                                                    ? { software: item.id, version: event.target.value }
                                                    : null
                                            );
                                            setBuild(null);
                                            setPlan(null);
                                        }}
                                    >
                                        <option value=''>Select a version</option>
                                        {item.versions.map((version) => (
                                            <option key={version.version} value={version.version}>
                                                {version.version} · {version.channel}
                                            </option>
                                        ))}
                                    </select>
                                    {selected?.software === item.id && item.id !== 'paper' && (
                                        <button
                                            type='button'
                                            className='mt-3 rounded-md border border-primary px-3 py-2 text-sm text-primary'
                                            disabled={reviewing}
                                            onClick={() => void review()}
                                        >
                                            Review Change
                                        </button>
                                    )}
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
                                <select
                                    aria-label='Paper build'
                                    className='mt-3 w-full rounded-md border border-border bg-background p-2'
                                    value={build ?? ''}
                                    onChange={(event) =>
                                        setBuild(event.target.value ? Number(event.target.value) : null)
                                    }
                                >
                                    <option value=''>Select a build</option>
                                    {builds.data?.map((entry) => (
                                        <option key={entry.build} value={entry.build}>
                                            Build {entry.build} · {entry.channel}
                                        </option>
                                    ))}
                                </select>
                                <button
                                    type='button'
                                    className='mt-3 rounded-md border border-primary px-3 py-2 text-sm text-primary disabled:opacity-50'
                                    disabled={!build || reviewing}
                                    onClick={() => void review()}
                                >
                                    Review Change
                                </button>
                            </section>
                        )}
                        {reviewError && (
                            <p role='alert' className='text-sm text-destructive'>
                                {reviewError}
                            </p>
                        )}
                        <Dialog open={plan !== null} title='Software change review' onClose={() => setPlan(null)}>
                            {plan && (
                                <div className='space-y-4 text-sm'>
                                    <p className='rounded-md border border-border bg-card p-3 font-semibold'>
                                        Readiness: {plan.readiness.toUpperCase()}
                                    </p>
                                    <div className='grid gap-3 sm:grid-cols-2'>
                                        <p>
                                            Current:{' '}
                                            {plan.current
                                                ? `${plan.current.software} · ${plan.current.minecraft_version} (administrator attested)`
                                                : 'No verified installed version'}
                                        </p>
                                        <p>
                                            Target: {plan.target.software} · {plan.target.version}
                                            {plan.target.build ? ` · build ${plan.target.build}` : ''} ·{' '}
                                            {plan.target.channel}
                                        </p>
                                    </div>
                                    <p>
                                        Artifact: {plan.artifact.kind} · checksum {plan.artifact.status}
                                    </p>
                                    <ul className='max-h-80 space-y-2 overflow-y-auto'>
                                        {plan.checks.map((check) => (
                                            <li
                                                key={`${check.area}-${check.detail}`}
                                                className='rounded-md border border-border p-3'
                                            >
                                                <strong className='capitalize'>
                                                    {check.area.replaceAll('_', ' ')} · {check.status}
                                                </strong>
                                                <p className='mt-1 text-muted-foreground'>{check.detail}</p>
                                            </li>
                                        ))}
                                    </ul>
                                    <p className='font-semibold'>{plan.message}</p>
                                    <button
                                        type='button'
                                        className='rounded-md border border-border px-3 py-2'
                                        onClick={() => setPlan(null)}
                                    >
                                        Close review
                                    </button>
                                </div>
                            )}
                        </Dialog>
                    </>
                )}
            </div>
        </ServerContentBlock>
    );
}
