// @vitest-environment jsdom

import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { expect, it, vi } from 'vitest';
import http from '@/api/http';
import AnnouncementBanners, { type Announcement } from './AnnouncementBanners';

it('renders multiple notices as text and removes only the notice dismissed by this user', async () => {
    const first: Announcement = {
        id: 12,
        title: 'Scheduled work',
        body: '<img src=x onerror=alert(1)>',
        type: 'warning',
        published: true,
        dismissible: true,
        starts_at: null,
        expires_at: null,
    };
    const second = { ...first, id: 13, title: 'Service information', body: 'Read this notice.', dismissible: false };
    const get = vi
        .spyOn(http, 'get')
        .mockResolvedValueOnce({ data: [first, second] })
        .mockResolvedValue({ data: [second] });
    const post = vi.spyOn(http, 'post').mockResolvedValue({ status: 204 });

    const { container } = render(
        <QueryClientProvider client={new QueryClient()}>
            <AnnouncementBanners />
        </QueryClientProvider>
    );

    expect(await screen.findByText(first.body)).toBeVisible();
    expect(container.querySelector('img')).toBeNull();
    expect(screen.queryByRole('button', { name: 'Dismiss Service information' })).toBeNull();
    fireEvent.click(screen.getByRole('button', { name: 'Dismiss Scheduled work' }));
    await waitFor(() => expect(screen.queryByText('Scheduled work')).toBeNull());
    expect(screen.getByText(second.title)).toBeVisible();
    expect(post).toHaveBeenCalledWith('/api/client/announcements/12/dismiss');

    get.mockRestore();
    post.mockRestore();
});
