type Appearance = {
    card_layout?: 'compact' | 'premium' | 'banner';
    assets?: Record<string, string | null>;
};

export function panelAppearance(): Appearance {
    const boot = window as Window & { SiteConfiguration?: { appearance?: Appearance } };

    return boot.SiteConfiguration?.appearance ?? {};
}

export function panelName(): string {
    const boot = window as Window & { SiteConfiguration?: { name?: string } };

    return boot.SiteConfiguration?.name ?? 'IbisPanel';
}
