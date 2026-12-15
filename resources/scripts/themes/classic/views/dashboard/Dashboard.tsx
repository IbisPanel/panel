import { AnnouncementBanners, PageContentBlock } from '@/sdk';
import { View, type ViewProps } from '@/sdk/theme';
import PageStatus from '../shared/PageStatus';

export default function Dashboard({ model, className }: ViewProps<'page.dashboard'>) {
    return (
        <PageContentBlock title='Dashboard' className={className}>
            <AnnouncementBanners />
            <PageStatus model={model}>
                <View name='dashboard.serverList' />
            </PageStatus>
        </PageContentBlock>
    );
}
