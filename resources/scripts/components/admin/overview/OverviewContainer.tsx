import { BookOpen, Code2, HeartHandshake, LifeBuoy } from 'lucide-react';
import { Link, type LinkProps } from '@tanstack/react-router';
import Icon from '@/components/elements/Icon';
import { useAdminVersion } from '@/api/admin/version/queries';
import { getBootstrapSiteSettings } from '@/bootstrap';
import AdminContentBlock from '@/components/admin/AdminContentBlock';
import OverviewVersionCard from '@/components/admin/overview/OverviewVersionCard';
import Spinner from '@/components/elements/Spinner';
import { httpErrorToHuman } from '@/api/http';
import { ServerError } from '@/components/elements/ScreenBlock';
import Slot from '@/extensions/Slot';
import { interactiveSurfaceClass } from '@/components/ui/styles';
import { cn } from '@/lib/cn';

const sections: { to: LinkProps['to']; label: string; description: string }[] = [
    { to: '/panel/users', label: 'Users', description: 'Create, edit, and remove user accounts.' },
    { to: '/panel/locations', label: 'Locations', description: 'Group nodes into physical locations.' },
    { to: '/panel/nodes', label: 'Nodes', description: 'Manage Wings daemons and allocations.' },
    { to: '/panel/servers', label: 'Servers', description: 'Provision and manage game servers.' },
    { to: '/panel/databases', label: 'Database Hosts', description: 'Configure MySQL hosts for server databases.' },
    { to: '/panel/mounts', label: 'Mounts', description: 'Define host → container mount points.' },
    { to: '/panel/eggs', label: 'Eggs', description: 'Manage server templates and variables.' },
    { to: '/panel/settings', label: 'Settings', description: 'General, mail, and advanced configuration.' },
    { to: '/panel/api', label: 'API Keys', description: 'Issue application API credentials.' },
];

const externalLinks = [
    { id: 'community', label: 'IbisPanel Community', icon: LifeBuoy },
    { id: 'documentation', label: 'IbisPanel Documentation', icon: BookOpen },
    { id: 'source', label: 'IbisPanel Source', icon: Code2 },
    { id: 'support', label: 'Support IbisPanel', icon: HeartHandshake },
] as const;

export default function OverviewContainer() {
    const { data: version, error, refetch } = useAdminVersion();
    const links = getBootstrapSiteSettings()?.product_links;

    if (error && !version) {
        return <ServerError message={httpErrorToHuman(error)} onRetry={() => refetch()} />;
    }

    return (
        <AdminContentBlock
            title='Admin Overview'
            heading='Administration'
            description='Manage your users, infrastructure, servers, and panel settings.'
        >
            <Slot name='panel.overview.before' />
            {version ? (
                <>
                    <OverviewVersionCard version={version} />
                    <div className='mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4'>
                        {externalLinks.map(
                            (link) =>
                                links?.[link.id] && (
                                    <a
                                        key={link.id}
                                        href={links[link.id]}
                                        target='_blank'
                                        rel='noreferrer'
                                        className={cn(
                                            'inline-flex items-center justify-center rounded-sm border border-border bg-card px-4 py-3 text-sm font-medium text-foreground no-underline hover:text-accent',
                                            interactiveSurfaceClass
                                        )}
                                    >
                                        <Icon icon={link.icon} className='mr-2 h-4 w-4' />
                                        {link.label}
                                    </a>
                                )
                        )}
                    </div>
                </>
            ) : (
                <Spinner size='large' centered />
            )}
            <div className='grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'>
                {sections.map((s) => (
                    <Link
                        key={s.to}
                        to={s.to}
                        className={cn(
                            'block rounded-sm border border-transparent bg-card p-5 no-underline',
                            interactiveSurfaceClass
                        )}
                    >
                        <p className='text-foreground font-medium'>{s.label}</p>
                        <p className='text-muted-foreground text-sm mt-1'>{s.description}</p>
                    </Link>
                ))}
            </div>
            <details className='mt-6 text-sm text-muted-foreground'>
                <summary className='cursor-pointer'>About and third-party notices</summary>
                <p className='mt-2'>
                    IbisPanel is maintained by IbisPanel Software and builds on Pterodactyl Panel and Wings. Original
                    credits and licenses are retained in the relevant source repositories.
                </p>
            </details>
            <Slot name='panel.overview.after' />
        </AdminContentBlock>
    );
}
