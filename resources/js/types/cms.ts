import type { FormDataConvertible } from '@inertiajs/core';

export type Translatable = {
    en?: string | null;
    np?: string | null;
    [locale: string]: string | null | undefined;
};

export type TranslatableValue = Translatable | string | null | undefined;

export type SectionHeadingData = {
    eyebrow?: TranslatableValue;
    title?: TranslatableValue;
    subtitle?: TranslatableValue;
};

export type FieldType =
    | 'text'
    | 'textarea'
    | 'rich_text'
    | 'slug'
    | 'number'
    | 'toggle'
    | 'select'
    | 'color'
    | 'image'
    | 'url'
    | 'icon'
    | 'datetime'
    | 'repeater';

export type FieldOption = {
    value: string | number;
    label: string;
};

export type FieldDefinition = {
    name: string;
    type: FieldType;
    label: string;
    translatable?: boolean;
    required?: boolean;
    help?: string;
    placeholder?: string;
    width?: 'full' | 'half';
    rows?: number;
    source?: string;
    alignmentSource?: string;
    maxItems?: number;
    reorderable?: boolean;
    options?: FieldOption[];
    fields?: FieldDefinition[];
    default?: FormDataConvertible;
};

export type FieldValues = Record<string, FormDataConvertible>;

export type BlockDefinition = {
    type: string;
    label: string;
    description: string;
    icon: string;
    fields: FieldDefinition[];
    defaults: FieldValues;
    settingsDefaults: FieldValues;
};

export type BlockSettings = {
    anchor?: string | null;
    background?: 'white' | 'soft' | 'primary' | 'dark';
    spacing?: 'none' | 'sm' | 'md' | 'lg';
    hide_on_mobile?: boolean;
};

export type StoredBlock = {
    id: string;
    type: string;
    enabled: boolean;
    settings: FieldValues;
    data: FieldValues;
};

export type RenderedBlock<
    TData = Record<string, unknown>,
    TResolved = Record<string, unknown>,
> = {
    id: string | null;
    type: string;
    settings: BlockSettings;
    data: TData;
    resolved: TResolved;
};

export type CtaFields<TPrefix extends string> = {
    [K in `${TPrefix}_label`]?: TranslatableValue;
} & {
    [K in `${TPrefix}_url`]?: string | null;
};

export type LinkItem = {
    label: TranslatableValue;
    url?: string | null;
    description?: TranslatableValue;
    children?: LinkItem[];
};

export type SiteSettings = {
    company_name: TranslatableValue;
    short_name: string;
    tagline: TranslatableValue;
    description: TranslatableValue;
    logo: string | null;
    logo_light: string | null;
    favicon: string | null;
    registration_no: string | null;
    vat_no: string | null;
    registration_date: string | null;
    phones: { label: TranslatableValue; number: string }[];
    emails: { label: TranslatableValue; address: string }[];
    addresses: { label: TranslatableValue; address: TranslatableValue }[];
    map_url: string | null;
    working_hours: TranslatableValue;
    socials: { platform: string; url: string }[];
    show_topbar: boolean;
    topbar_text: TranslatableValue;
    seo_title: TranslatableValue;
    seo_description: TranslatableValue;
};

export type ThemeSettings = {
    primary: string;
    primary_dark: string;
    accent: string;
    secondary: string;
    success: string;
    teal: string;
    text: string;
    text_muted: string;
    background_soft: string;
    border: string;
    dark: string;
    heading_font: string;
    body_font: string;
    radius: 'sm' | 'md' | 'lg';
    button_style: 'pill' | 'rounded' | 'square';
    sticky_header: boolean;
};

export type NavigationSettings = {
    items: LinkItem[];
    cta_label: TranslatableValue;
    cta_url: string | null;
};

export type FooterSettings = {
    about: TranslatableValue;
    columns: { title: TranslatableValue; links: LinkItem[] }[];
    contact_title: TranslatableValue;
    show_brands: boolean;
    copyright: TranslatableValue;
    legal_text: TranslatableValue;
    legal_links: LinkItem[];
};

export type BrandSummary = {
    id: number;
    name: TranslatableValue;
    short_name: string;
    tagline?: TranslatableValue;
    description?: TranslatableValue;
    logo: string | null;
    icon: string | null;
    accent_color: string | null;
    url: string | null;
};

export type SitePageProps = {
    site: SiteSettings;
    theme: ThemeSettings;
    navigation: NavigationSettings;
    footer: FooterSettings;
    brands: BrandSummary[];
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    links: { url: string | null; label: string; active: boolean }[];
    next_page_url: string | null;
    prev_page_url: string | null;
};

export type MediaItem = {
    id: number;
    path: string;
    url: string;
    filename: string;
    mime_type: string;
    size: number;
    width: number | null;
    height: number | null;
    alt: string | null;
    created_at: string;
};

export type ResourceSummary = {
    key: string;
    label: string;
    singularLabel: string;
    icon: string;
};
