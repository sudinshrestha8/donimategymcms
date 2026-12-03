<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ChevronDown, Menu, X } from '@lucide/vue';
import { onBeforeUnmount, ref } from 'vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteLogo from '@/components/site/SiteLogo.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type { LinkItem } from '@/types/cms';

const { navigation, theme } = useSite();
const { t } = useTranslate();
const { currentUrl } = useCurrentUrl();

const mobileOpen = ref(false);
const openSubmenu = ref<number | null>(null);

function isActive(item: LinkItem): boolean {
    const urls = [item.url, ...(item.children ?? []).map((child) => child.url)];

    return urls.some(
        (url) =>
            !!url &&
            !url.includes('#') &&
            (url === '/'
                ? currentUrl.value === '/'
                : currentUrl.value.startsWith(url)),
    );
}

function toggleSubmenu(index: number): void {
    openSubmenu.value = openSubmenu.value === index ? null : index;
}

const removeListener = router.on('navigate', () => {
    mobileOpen.value = false;
    openSubmenu.value = null;
});

onBeforeUnmount(removeListener);
</script>

<template>
    <header
        :class="
            cn(
                'z-40 border-b border-site-border/70 bg-site-bg/90 backdrop-blur supports-[backdrop-filter]:bg-site-bg/75',
                theme.sticky_header && 'sticky top-0',
            )
        "
    >
        <div
            class="site-container flex h-20 items-center justify-between gap-6"
        >
            <SmartLink href="/" class="shrink-0">
                <SiteLogo />
            </SmartLink>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
                <div
                    v-for="(item, index) in navigation.items"
                    :key="index"
                    class="group relative"
                >
                    <SmartLink
                        v-if="!item.children?.length"
                        :href="item.url || '#'"
                        :class="
                            cn(
                                'rounded-lg px-3 py-2 font-heading text-[1.05rem] font-semibold tracking-wider uppercase transition-colors hover:text-site-accent',
                                isActive(item)
                                    ? 'text-site-accent'
                                    : 'text-site-ink/80',
                            )
                        "
                    >
                        {{ t(item.label) }}
                    </SmartLink>
                    <template v-else>
                        <button
                            type="button"
                            :class="
                                cn(
                                    'flex items-center gap-1 rounded-lg px-3 py-2 font-heading text-[1.05rem] font-semibold tracking-wider uppercase transition-colors hover:text-site-accent',
                                    isActive(item)
                                        ? 'text-site-accent'
                                        : 'text-site-ink/80',
                                )
                            "
                            aria-haspopup="true"
                        >
                            {{ t(item.label) }}
                            <ChevronDown
                                class="size-4 transition-transform group-focus-within:rotate-180 group-hover:rotate-180"
                            />
                        </button>
                        <div
                            class="invisible absolute top-full left-1/2 w-72 -translate-x-1/2 pt-3 opacity-0 transition-all duration-200 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100"
                        >
                            <div
                                class="rounded-card border border-site-border bg-site-surface p-2 shadow-card-hover"
                            >
                                <SmartLink
                                    v-for="child in item.children"
                                    :key="child.url ?? t(child.label)"
                                    :href="child.url || '#'"
                                    class="block rounded-lg px-3 py-2.5 transition-colors hover:bg-site-soft"
                                >
                                    <span
                                        class="block text-sm font-semibold text-site-ink"
                                    >
                                        {{ t(child.label) }}
                                    </span>
                                    <span
                                        v-if="t(child.description)"
                                        class="mt-0.5 block text-xs text-site-muted"
                                    >
                                        {{ t(child.description) }}
                                    </span>
                                </SmartLink>
                            </div>
                        </div>
                    </template>
                </div>
            </nav>

            <div class="flex items-center gap-3">
                <SiteButton
                    v-if="navigation.cta_url && t(navigation.cta_label)"
                    :href="navigation.cta_url"
                    variant="accent"
                    class="hidden sm:inline-flex"
                >
                    {{ t(navigation.cta_label) }}
                </SiteButton>
                <button
                    type="button"
                    class="inline-flex size-11 items-center justify-center rounded-lg border border-site-border text-site-ink lg:hidden"
                    :aria-expanded="mobileOpen"
                    aria-controls="mobile-menu"
                    :aria-label="mobileOpen ? 'Close menu' : 'Open menu'"
                    @click="mobileOpen = !mobileOpen"
                >
                    <X v-if="mobileOpen" class="size-5" />
                    <Menu v-else class="size-5" />
                </button>
            </div>
        </div>

        <div
            v-show="mobileOpen"
            id="mobile-menu"
            class="max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-site-border bg-site-bg lg:hidden"
        >
            <nav class="site-container flex flex-col py-4" aria-label="Mobile">
                <div
                    v-for="(item, index) in navigation.items"
                    :key="index"
                    class="border-b border-site-border/60 last:border-0"
                >
                    <SmartLink
                        v-if="!item.children?.length"
                        :href="item.url || '#'"
                        class="block py-3 font-heading text-lg font-semibold tracking-wider text-site-ink uppercase"
                        @click="mobileOpen = false"
                    >
                        {{ t(item.label) }}
                    </SmartLink>
                    <template v-else>
                        <button
                            type="button"
                            class="flex w-full items-center justify-between py-3 font-heading text-lg font-semibold tracking-wider text-site-ink uppercase"
                            :aria-expanded="openSubmenu === index"
                            @click="toggleSubmenu(index)"
                        >
                            {{ t(item.label) }}
                            <ChevronDown
                                :class="
                                    cn(
                                        'size-4 transition-transform',
                                        openSubmenu === index && 'rotate-180',
                                    )
                                "
                            />
                        </button>
                        <div
                            v-show="openSubmenu === index"
                            class="mb-3 space-y-1 border-l-2 border-site-accent pl-4"
                        >
                            <SmartLink
                                v-for="child in item.children"
                                :key="child.url ?? t(child.label)"
                                :href="child.url || '#'"
                                class="block py-2 text-sm text-site-muted"
                                @click="mobileOpen = false"
                            >
                                {{ t(child.label) }}
                            </SmartLink>
                        </div>
                    </template>
                </div>
                <SiteButton
                    v-if="navigation.cta_url && t(navigation.cta_label)"
                    :href="navigation.cta_url"
                    variant="accent"
                    class="mt-4 sm:hidden"
                >
                    {{ t(navigation.cta_label) }}
                </SiteButton>
            </nav>
        </div>
    </header>
</template>
