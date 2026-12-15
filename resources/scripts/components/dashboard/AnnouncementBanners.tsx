import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { X } from 'lucide-react';
import { toast } from 'sonner';
import http, { httpErrorToHuman } from '@/api/http';

export const activeAnnouncementsKey = ['announcements', 'active'] as const;

export interface Announcement {
    id: number;
    title: string;
    body: string;
    type: 'info' | 'success' | 'warning' | 'danger';
    published: boolean;
    dismissible: boolean;
    starts_at: string | null;
    expires_at: string | null;
}

export const announcementColors = {
    info: 'border-primary bg-primary/10',
    success: 'border-success bg-success/10',
    warning: 'border-warning bg-warning/10',
    danger: 'border-destructive bg-destructive/10',
} satisfies Record<Announcement['type'], string>;

export default function AnnouncementBanners() {
    const client = useQueryClient();
    const { data = [] } = useQuery({
        queryKey: activeAnnouncementsKey,
        queryFn: () => http.get<Announcement[]>('/api/client/announcements').then(({ data }) => data),
        refetchOnMount: 'always',
        refetchOnWindowFocus: 'always',
        refetchInterval: 15_000,
    });
    const dismiss = useMutation({
        mutationFn: (id: number) => http.post(`/api/client/announcements/${id}/dismiss`),
        onSuccess: async (_, id) => {
            client.setQueryData<Announcement[]>(activeAnnouncementsKey, (items) =>
                items?.filter((item) => item.id !== id)
            );
            await client.invalidateQueries({ queryKey: activeAnnouncementsKey });
        },
        onError: (error) => toast.error(httpErrorToHuman(error)),
    });

    if (!data.length) {
        return null;
    }

    return (
        <div className='space-y-3 mb-6' aria-label='Announcements'>
            {data.map((announcement) => (
                <section
                    key={announcement.id}
                    className={`relative rounded-md border-l-4 p-4 ${announcementColors[announcement.type]}`}
                >
                    <h2 className={announcement.dismissible ? 'pr-8 font-semibold' : 'font-semibold'}>
                        {announcement.title}
                    </h2>
                    <p className='mt-1 whitespace-pre-wrap break-words text-sm'>{announcement.body}</p>
                    {announcement.dismissible && (
                        <button
                            type='button'
                            className='absolute right-3 top-3'
                            aria-label={`Dismiss ${announcement.title}`}
                            onClick={() => dismiss.mutate(announcement.id)}
                            disabled={dismiss.isPending}
                        >
                            <X size={16} />
                        </button>
                    )}
                </section>
            ))}
        </div>
    );
}
