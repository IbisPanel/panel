import type { AdminVersion } from '@/api/admin/version/queries';
import { Alert } from '@/components/elements/alert';

export default function OverviewVersionCard({ version }: { version: AdminVersion }) {
    return (
        <Alert
            type={version.is_latest ? 'success' : 'warning'}
            title={version.is_latest ? 'Current IbisPanel build' : 'Upstream base release available for review'}
            className='mb-6'
        >
            {version.is_latest ? (
                <>
                    You are running version <code className='font-mono'>{version.current}</code>.
                </>
            ) : (
                <>
                    You are running IbisPanel build <code className='font-mono'>{version.current}</code>. The upstream
                    base reports version <code className='font-mono'>{version.latest}</code>.
                </>
            )}
        </Alert>
    );
}
