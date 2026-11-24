import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { HtmlRichText, TranslatableRichText } from '@/lib/richText';
import type { TranslatableValue } from '@/types/cms';

/**
 * Resolves CMS translatable values ({ en, np }) for the active locale
 * and turns stored media paths into public URLs.
 */
export function useTranslate() {
    const page = usePage();

    const locale = computed(() => (page.props.locale as string) ?? 'en');
    const fallbackLocale = computed(
        () => (page.props.fallbackLocale as string) ?? 'en',
    );

    function t(value: TranslatableValue): string {
        if (value === null || value === undefined) {
            return '';
        }

        if (typeof value === 'string') {
            return value;
        }

        return value[locale.value] || value[fallbackLocale.value] || '';
    }

    function richText(value: TranslatableRichText): string | HtmlRichText {
        if (typeof value === 'string' || !value) {
            return value ?? '';
        }

        if (typeof value.html === 'string') {
            return { html: value.html };
        }

        return value[locale.value] || value[fallbackLocale.value] || '';
    }

    function mediaUrl(path: string | null | undefined): string | null {
        if (!path) {
            return null;
        }

        if (/^(https?:)?\/\//.test(path) || path.startsWith('/')) {
            return path;
        }

        return `${page.props.mediaBaseUrl as string}/${path.replace(/^\/+/, '')}`;
    }

    return { t, richText, mediaUrl, locale };
}
