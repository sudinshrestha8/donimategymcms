import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { SitePageProps } from '@/types/cms';

/**
 * Typed access to the CMS globals shared with every public page.
 */
export function useSite() {
    const page = usePage<SitePageProps>();

    return {
        site: computed(() => page.props.site),
        theme: computed(() => page.props.theme),
        navigation: computed(() => page.props.navigation),
        footer: computed(() => page.props.footer),
        brands: computed(() => page.props.brands ?? []),
    };
}
