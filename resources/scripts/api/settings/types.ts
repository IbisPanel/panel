export interface SiteSettings {
    name: string;
    locale: string;
    appearance?: {
        accent: string;
        default_mode: 'dark' | 'light';
        card_layout: 'compact' | 'premium' | 'banner';
        glass: boolean;
        banners_enabled: boolean;
        assets: Record<
            | 'login_logo'
            | 'login_logo_light'
            | 'nav_logo'
            | 'nav_logo_light'
            | 'favicon'
            | 'login_background'
            | 'global_banner',
            string | null
        >;
    };
    recaptcha: {
        enabled: boolean;
        siteKey: string;
    };
}
