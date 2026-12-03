<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import SiteFooter from '@/components/site/SiteFooter.vue';
import SiteHeader from '@/components/site/SiteHeader.vue';
import SiteTopBar from '@/components/site/SiteTopBar.vue';
import WhatsAppButton from '@/components/site/WhatsAppButton.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';

const { site, theme } = useSite();
const { mediaUrl } = useTranslate();

const radii = { sm: '4px', md: '8px', lg: '16px' } as const;
const buttonRadii = { pill: '999px', rounded: '6px', square: '2px' } as const;

const themeStyle = computed(() => {
    const tokens = theme.value;

    return {
        '--site-primary': tokens.primary,
        '--site-primary-dark': tokens.primary_dark,
        '--site-accent': tokens.accent,
        '--site-secondary': tokens.secondary,
        '--site-success': tokens.success,
        '--site-teal': tokens.teal,
        '--site-text': tokens.text,
        '--site-text-muted': tokens.text_muted,
        '--site-bg-soft': tokens.background_soft,
        '--site-border': tokens.border,
        '--site-dark': tokens.dark,
        '--site-bg': tokens.background,
        '--site-surface': tokens.surface,
        '--site-heading': tokens.heading,
        '--site-font-heading': `'${tokens.heading_font}', ui-sans-serif, system-ui, sans-serif`,
        '--site-font-body': `'${tokens.body_font}', 'Noto Sans Devanagari', ui-sans-serif, system-ui, sans-serif`,
        '--site-radius': radii[tokens.radius] ?? radii.md,
        '--site-button-radius':
            buttonRadii[tokens.button_style] ?? buttonRadii.rounded,
    };
});

const fontsHref = computed(() => {
    const families = [
        ...new Set([theme.value.heading_font, theme.value.body_font]),
    ]
        .filter(Boolean)
        .map(
            (family) =>
                `family=${encodeURIComponent(family).replace(/%20/g, '+')}:wght@400;500;600;700;800`,
        );

    return `https://fonts.googleapis.com/css2?${families.join('&')}&family=Noto+Sans+Devanagari:wght@400;600&display=swap`;
});

const favicon = computed(() => mediaUrl(site.value.favicon));
const pageBackground = computed(
    () =>
        `html { background-color: ${theme.value.background}; color-scheme: light; }`,
);
</script>

<template>
    <div
        class="flex min-h-screen flex-col bg-site-bg font-body text-site-ink antialiased"
        :style="themeStyle"
    >
        <Head>
            <link rel="preconnect" href="https://fonts.googleapis.com" />
            <link
                rel="preconnect"
                href="https://fonts.gstatic.com"
                crossorigin=""
            />
            <link rel="stylesheet" :href="fontsHref" />
            <link v-if="favicon" rel="icon" :href="favicon" />
            <component :is="'style'" head-key="site-background">{{
                pageBackground
            }}</component>
        </Head>

        <a
            href="#main"
            class="sr-only z-50 rounded-md bg-site-primary px-4 py-2 text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3"
        >
            Skip to content
        </a>

        <SiteTopBar v-if="site.show_topbar" />
        <SiteHeader />

        <main id="main" class="flex-1">
            <slot />
        </main>

        <SiteFooter />
        <WhatsAppButton />
    </div>
</template>
