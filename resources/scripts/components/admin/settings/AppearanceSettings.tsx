import { useEffect, useRef, useState, type ChangeEvent } from 'react';
import { useQuery } from '@tanstack/react-query';
import { toast } from 'sonner';
import http, { httpErrorToHuman, httpValidationErrors } from '@/api/http';
import { useNavigationBlocker } from '@/plugins/useNavigationBlocker';

type Slot =
    | 'login_logo'
    | 'login_logo_light'
    | 'nav_logo'
    | 'nav_logo_light'
    | 'favicon'
    | 'login_background'
    | 'global_banner';
type Appearance = {
    company_name: string;
    accent: string;
    default_mode: 'dark' | 'light';
    card_layout: 'compact' | 'premium' | 'banner';
    glass: boolean;
    banners_enabled: boolean;
    assets: Record<Slot, string | null>;
    egg_banners: Record<string, string | null>;
    server_banners: Record<string, string | null>;
};
type Draft = Pick<Appearance, 'company_name' | 'accent' | 'default_mode' | 'card_layout' | 'glass' | 'banners_enabled'>;
const draftFrom = (data: Appearance): Draft => ({
    company_name: data.company_name,
    accent: data.accent,
    default_mode: data.default_mode,
    card_layout: data.card_layout,
    glass: data.glass,
    banners_enabled: data.banners_enabled,
});
const assetLabels = {
    login_logo: 'Login logo',
    login_logo_light: 'Login logo for light mode',
    nav_logo: 'Navigation logo or icon',
    nav_logo_light: 'Navigation logo for light mode',
    favicon: 'Browser and app icon',
    login_background: 'Login background',
    global_banner: 'Global server banner',
} satisfies Record<Slot, string>;
const base = '/api/admin/settings/appearance';
const inputClass =
    'w-full rounded-md border border-border bg-background px-3 py-2 text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';
const secondaryButton = 'rounded-md border border-border px-3 py-2 text-sm hover:bg-popover disabled:opacity-50';

// The editor coordinates independent image and scalar settings sections.
// oxlint-disable-next-line eslint/complexity
export default function AppearanceSettings({ readOnly }: { readOnly: boolean }) {
    const { data, error, refetch } = useQuery({
        queryKey: ['admin', 'appearance'],
        queryFn: () => http.get<Appearance>(base).then((response) => response.data),
    });
    const [draft, setDraft] = useState<Draft | null>(null);
    const [busy, setBusy] = useState(false);
    const [targetType, setTargetType] = useState<'egg_banner' | 'server_banner'>('egg_banner');
    const [targetId, setTargetId] = useState('');
    const [targetFile, setTargetFile] = useState<File | null>(null);
    const [validationErrors, setValidationErrors] = useState<Record<string, string>>({});
    const saved = useRef(false);

    useEffect(() => {
        if (data) {
            setDraft(draftFrom(data));
        }
    }, [data]);
    const dirty = !!draft && !!data && JSON.stringify(draft) !== JSON.stringify(draftFrom(data));

    useNavigationBlocker(() => dirty && !saved.current);
    const set = <K extends keyof Draft>(key: K, value: Draft[K]) => {
        setDraft((current) => current && { ...current, [key]: value });
        setValidationErrors((current) => ({ ...current, [key]: '' }));
    };

    const changed = async (action: () => Promise<unknown>, success: string, reload = false) => {
        setBusy(true);
        try {
            await action();
            await refetch();
            toast.success(success);

            if (reload) {
                saved.current = true;
                window.location.reload();
            }
        } catch (cause) {
            setValidationErrors(httpValidationErrors(cause));
            toast.error(httpErrorToHuman(cause));
        } finally {
            setBusy(false);
        }
    };

    const save = () => draft && changed(() => http.put(base, draft), 'Appearance saved', true);

    const upload = (slot: Slot | 'egg_banner' | 'server_banner', image: File, id?: number) => {
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(image.type) || image.size > 4 * 1024 * 1024) {
            toast.error('Choose a PNG, JPEG or WebP image under 4 MB.');

            return;
        }

        const body = new FormData();

        body.set('slot', slot);

        body.set('image', image);

        if (id) {
            body.set('target_id', String(id));
        }

        void changed(() => http.post(`${base}/image`, body), `${assetLabels[slot as Slot] ?? 'Banner'} updated`);
    };

    const clear = (slot: Slot | 'egg_banner' | 'server_banner', id?: number) =>
        changed(() => http.delete(`${base}/image`, { data: { slot, target_id: id } }), 'Default image restored');
    const imageInput = (slot: Slot, url: string | null) => (
        <div key={slot} className='rounded-lg border border-border p-4'>
            <h3 className='font-medium'>{assetLabels[slot]}</h3>
            <div className='my-3 flex h-24 items-center justify-center overflow-hidden rounded-md border border-border bg-background'>
                {url ? (
                    <img
                        src={url}
                        alt={`${assetLabels[slot]} preview`}
                        className='max-h-full max-w-full object-contain'
                    />
                ) : (
                    <span className='text-sm text-muted-foreground'>Default surface</span>
                )}
            </div>
            <div className='flex flex-wrap gap-2'>
                <input
                    type='file'
                    accept='image/png,image/jpeg,image/webp'
                    aria-label={`Upload ${assetLabels[slot]}`}
                    disabled={busy}
                    className='max-w-full text-xs'
                    onChange={(event: ChangeEvent<HTMLInputElement>) => {
                        const file = event.target.files?.[0];

                        if (file) {
                            upload(slot, file);
                        }

                        event.target.value = '';
                    }}
                />
                <button type='button' className={secondaryButton} disabled={busy} onClick={() => clear(slot)}>
                    Reset
                </button>
            </div>
        </div>
    );

    if (error) {
        return (
            <p role='alert' className='text-destructive'>
                {httpErrorToHuman(error)}
            </p>
        );
    }

    if (!data || !draft) {
        return <p role='status'>Loading appearance settings…</p>;
    }

    const targetUrl = targetType === 'egg_banner' ? data.egg_banners[targetId] : data.server_banners[targetId];
    const previewBanner = data.assets.global_banner;

    return (
        <fieldset disabled={readOnly} className='space-y-7 text-foreground'>
            <section className='rounded-lg border border-border bg-card p-5'>
                <h2 className='text-xl font-semibold'>Identity and theme</h2>
                <p className='mt-1 text-sm text-muted-foreground'>
                    Changes are stored by the panel and appear after saving, without rebuilding assets.
                </p>
                <div className='mt-5 grid gap-5 md:grid-cols-2'>
                    <label className='block text-sm'>
                        Company name
                        <input
                            className={`${inputClass} mt-2`}
                            value={draft.company_name}
                            aria-invalid={!!validationErrors.company_name}
                            maxLength={100}
                            disabled={readOnly || busy}
                            onChange={(event) => set('company_name', event.target.value)}
                        />
                        {validationErrors.company_name && (
                            <span role='alert' className='text-destructive'>
                                {validationErrors.company_name}
                            </span>
                        )}
                    </label>
                    <label className='block text-sm'>
                        Accent color
                        <span className='mt-2 flex gap-2'>
                            <input
                                type='color'
                                aria-label='Accent color picker'
                                value={draft.accent}
                                onChange={(event) => set('accent', event.target.value)}
                                className='h-10 w-14'
                            />
                            <input
                                className={inputClass}
                                value={draft.accent}
                                aria-invalid={!!validationErrors.accent}
                                onChange={(event) => set('accent', event.target.value)}
                            />
                        </span>
                        {validationErrors.accent && (
                            <span role='alert' className='text-destructive'>
                                {validationErrors.accent}
                            </span>
                        )}
                    </label>
                    <label className='block text-sm'>
                        Default appearance
                        <select
                            className={`${inputClass} mt-2`}
                            value={draft.default_mode}
                            onChange={(event) => set('default_mode', event.target.value as Draft['default_mode'])}
                        >
                            <option value='dark'>Dark</option>
                            <option value='light'>Light</option>
                        </select>
                    </label>
                    <label className='block text-sm'>
                        Server card layout
                        <select
                            className={`${inputClass} mt-2`}
                            value={draft.card_layout}
                            onChange={(event) => set('card_layout', event.target.value as Draft['card_layout'])}
                        >
                            <option value='compact'>Compact</option>
                            <option value='premium'>Premium</option>
                            <option value='banner'>Banner</option>
                        </select>
                    </label>
                </div>
                <div className='mt-5 flex flex-wrap gap-6 text-sm'>
                    <label className='flex items-center gap-2'>
                        <input
                            type='checkbox'
                            checked={draft.glass}
                            onChange={(event) => set('glass', event.target.checked)}
                        />{' '}
                        Glass surfaces on server cards
                    </label>
                    <label className='flex items-center gap-2'>
                        <input
                            type='checkbox'
                            checked={draft.banners_enabled}
                            onChange={(event) => set('banners_enabled', event.target.checked)}
                        />{' '}
                        Show server banners
                    </label>
                </div>
                <div
                    className='ibis-appearance-preview mt-6 rounded-xl border border-border p-5'
                    data-preview-mode={draft.default_mode}
                >
                    <span className='text-xs uppercase tracking-widest' style={{ color: draft.accent }}>
                        Appearance preview
                    </span>
                    <div className='mt-3 flex flex-wrap items-center gap-4'>
                        <img
                            src={
                                draft.default_mode === 'light'
                                    ? (data.assets.nav_logo_light ?? data.assets.nav_logo ?? '/brand/ibis-icon-192.png')
                                    : (data.assets.nav_logo ?? '/brand/ibis-icon-192.png')
                            }
                            alt=''
                            className='h-10 w-10 object-contain'
                        />
                        <strong>{draft.company_name || 'Company name'}</strong>
                        <span className='ml-auto rounded-md px-3 py-1 text-xs' style={{ background: draft.accent }}>
                            {draft.card_layout} cards
                        </span>
                    </div>
                    <div
                        className='ibis-appearance-banner mt-4 h-14 rounded-md bg-cover bg-center'
                        style={
                            draft.banners_enabled && previewBanner
                                ? { backgroundImage: `url("${previewBanner}")` }
                                : undefined
                        }
                    />
                    <p className='mt-3 text-sm'>Example server · India / Local WSL</p>
                </div>
                <div className='mt-5 flex flex-wrap justify-end gap-2'>
                    <button
                        type='button'
                        className={secondaryButton}
                        disabled={!dirty || busy}
                        onClick={() => setDraft(draftFrom(data))}
                    >
                        Cancel
                    </button>
                    <button
                        type='button'
                        className={secondaryButton}
                        disabled={busy}
                        onClick={() => changed(() => http.post(`${base}/reset`), 'Appearance defaults restored', true)}
                    >
                        Reset theme defaults
                    </button>
                    <button
                        type='button'
                        className='rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50'
                        disabled={
                            !dirty || busy || !/^#[0-9a-fA-F]{6}$/.test(draft.accent) || !draft.company_name.trim()
                        }
                        onClick={save}
                    >
                        Save changes
                    </button>
                </div>
            </section>
            <section className='rounded-lg border border-border bg-card p-5'>
                <h2 className='text-xl font-semibold'>Brand images</h2>
                <p className='mt-1 text-sm text-muted-foreground'>
                    PNG, JPEG or WebP. Maximum 4 MB and 3200 × 1800 pixels. Login and navigation assets are independent.
                </p>
                <div className='mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3'>
                    {(Object.keys(assetLabels) as Slot[]).map((slot) => imageInput(slot, data.assets[slot]))}
                </div>
            </section>
            <section className='rounded-lg border border-border bg-card p-5'>
                <h2 className='text-xl font-semibold'>Egg and server banners</h2>
                <p className='mt-1 text-sm text-muted-foreground'>
                    A server banner takes priority over its Egg banner, then the global banner. Other workloads use the
                    neutral fallback until an image is assigned.
                </p>
                <div className='mt-5 grid gap-4 sm:grid-cols-2'>
                    <label className='text-sm'>
                        Banner scope
                        <select
                            className={`${inputClass} mt-2`}
                            value={targetType}
                            onChange={(event) => setTargetType(event.target.value as typeof targetType)}
                        >
                            <option value='egg_banner'>Egg default</option>
                            <option value='server_banner'>Individual server</option>
                        </select>
                    </label>
                    <label className='text-sm'>
                        Existing {targetType === 'egg_banner' ? 'Egg' : 'server'} ID
                        <input
                            className={`${inputClass} mt-2`}
                            type='number'
                            min='1'
                            value={targetId}
                            onChange={(event) => setTargetId(event.target.value)}
                        />
                    </label>
                </div>
                {targetUrl && (
                    <img
                        src={targetUrl}
                        alt='Current banner preview'
                        className='mt-4 h-32 w-full rounded-md object-cover'
                    />
                )}
                <div className='mt-4 flex flex-wrap gap-3'>
                    <input
                        type='file'
                        accept='image/png,image/jpeg,image/webp'
                        aria-label='Egg or server banner image'
                        disabled={busy}
                        onChange={(event) => setTargetFile(event.target.files?.[0] ?? null)}
                    />
                    <button
                        type='button'
                        className={secondaryButton}
                        disabled={busy || !targetFile || !Number.isInteger(Number(targetId)) || Number(targetId) < 1}
                        onClick={() => targetFile && upload(targetType, targetFile, Number(targetId))}
                    >
                        Upload banner
                    </button>
                    <button
                        type='button'
                        className={secondaryButton}
                        disabled={busy || !targetUrl}
                        onClick={() => clear(targetType, Number(targetId))}
                    >
                        Reset banner
                    </button>
                </div>
            </section>
        </fieldset>
    );
}
