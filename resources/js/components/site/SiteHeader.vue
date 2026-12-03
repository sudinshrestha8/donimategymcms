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
const openDropdown = ref<number | null>(null);
const previewing = ref<number | null>(null);
const dropdowns = ref<Record<number, HTMLElement | null>>({});
const triggers = ref<Record<number, HTMLElement | null>>({});

function matchesUrl(url: string | null | undefined): boolean {
    return (
        !!url &&
        !url.includes('#') &&
        (url === '/'
            ? currentUrl.value === '/'
            : currentUrl.value.startsWith(url))
    );
}

function isActive(item: LinkItem): boolean {
    return [item.url, ...(item.children ?? []).map((child) => child.url)].some(
        matchesUrl,
    );
}

function dropdownId(index: number): string {
    return `site-nav-dropdown-${index}`;
}

function canHover(event: PointerEvent): boolean {
    return (
        event.pointerType !== 'touch' &&
        window.matchMedia('(hover: hover)').matches
    );
}

function showDropdown(index: number): void {
    const dropdown = dropdowns.value[index];

    if (dropdown && !dropdown.matches(':popover-open')) {
        dropdown.showPopover();
    }
}

function hideDropdown(index: number): void {
    const dropdown = dropdowns.value[index];

    if (dropdown?.matches(':popover-open')) {
        dropdown.hidePopover();
    }
}

function onPointerEnter(index: number, event: PointerEvent): void {
    if (!canHover(event) || openDropdown.value === index) {
        return;
    }

    previewing.value = index;
    showDropdown(index);
}

function onPointerLeave(index: number): void {
    if (previewing.value === index) {
        previewing.value = null;
        hideDropdown(index);
    }
}

function onTriggerClick(index: number, event: MouseEvent): void {
    if (previewing.value === index) {
        previewing.value = null;
        event.preventDefault();
    }
}

function onFocusOut(index: number, event: FocusEvent): void {
    const next = event.relatedTarget as Node | null;

    if (next && !(event.currentTarget as HTMLElement).contains(next)) {
        hideDropdown(index);
    }
}

function onToggle(index: number, event: Event): void {
    const open = (event as ToggleEvent).newState === 'open';

    openDropdown.value = open
        ? index
        : openDropdown.value === index
          ? null
          : openDropdown.value;

    if (!open && previewing.value === index) {
        previewing.value = null;
    }

    if (open && !CSS.supports('position-area', 'block-end')) {
        placeDropdown(index);
    }
}

function placeDropdown(index: number): void {
    const dropdown = dropdowns.value[index];
    const trigger = triggers.value[index];

    if (!dropdown || !trigger) {
        return;
    }

    const anchor = trigger.getBoundingClientRect();
    const size = dropdown.getBoundingClientRect();
    let top = anchor.bottom + 8;

    if (top + size.height > window.innerHeight) {
        top = Math.max(0, anchor.top - size.height - 8);
    }

    const left = Math.min(
        Math.max(0, anchor.left),
        window.innerWidth - size.width,
    );

    dropdown.style.top = `${top}px`;
    dropdown.style.left = `${left}px`;
}

function toggleSubmenu(index: number): void {
    openSubmenu.value = openSubmenu.value === index ? null : index;
}

const removeListener = router.on('navigate', () => {
    mobileOpen.value = false;
    openSubmenu.value = null;

    if (openDropdown.value !== null) {
        hideDropdown(openDropdown.value);
    }
});

onBeforeUnmount(removeListener);
</script>

<template>
    <header
        :class="
            cn(
                'z-40 border-b border-site-border bg-site-bg/95 supports-backdrop-filter:bg-site-bg/85 supports-backdrop-filter:backdrop-blur-md',
                theme.sticky_header && 'sticky top-0',
            )
        "
    >
        <div
            class="site-container flex min-h-20 items-center justify-between gap-6"
        >
            <SmartLink href="/" class="shrink-0">
                <SiteLogo />
            </SmartLink>

            <nav class="hidden lg:block" aria-label="Main">
                <ul class="flex items-center gap-1">
                    <li
                        v-for="(item, index) in navigation.items"
                        :key="index"
                        @pointerenter="onPointerEnter(index, $event)"
                        @pointerleave="onPointerLeave(index)"
                        @focusout="onFocusOut(index, $event)"
                    >
                        <SmartLink
                            v-if="!item.children?.length"
                            :href="item.url || '#'"
                            :aria-current="
                                matchesUrl(item.url) ? 'page' : undefined
                            "
                            :class="
                                cn(
                                    'site-nav-link',
                                    isActive(item) && 'is-active',
                                )
                            "
                        >
                            {{ t(item.label) }}
                        </SmartLink>
                        <template v-else>
                            <button
                                :ref="
                                    (el) =>
                                        (triggers[index] =
                                            el as HTMLElement | null)
                                "
                                type="button"
                                :popovertarget="dropdownId(index)"
                                :aria-controls="dropdownId(index)"
                                :aria-expanded="openDropdown === index"
                                :class="
                                    cn(
                                        'site-nav-link flex items-center gap-1',
                                        isActive(item) && 'is-active',
                                    )
                                "
                                @click="onTriggerClick(index, $event)"
                            >
                                {{ t(item.label) }}
                                <ChevronDown
                                    :class="
                                        cn(
                                            'size-4 transition-transform motion-reduce:transition-none',
                                            openDropdown === index &&
                                                'rotate-180',
                                        )
                                    "
                                    aria-hidden="true"
                                />
                            </button>
                            <ul
                                :id="dropdownId(index)"
                                :ref="
                                    (el) =>
                                        (dropdowns[index] =
                                            el as HTMLElement | null)
                                "
                                popover="auto"
                                class="site-nav-dropdown rounded-card border border-site-border bg-site-surface p-2 text-site-ink shadow-card-hover"
                                @toggle="onToggle(index, $event)"
                            >
                                <li
                                    v-for="child in item.children"
                                    :key="child.url ?? t(child.label)"
                                >
                                    <SmartLink
                                        :href="child.url || '#'"
                                        :aria-current="
                                            matchesUrl(child.url)
                                                ? 'page'
                                                : undefined
                                        "
                                        class="block border-l-2 border-transparent px-3 py-2.5 transition-colors hover:border-site-primary hover:bg-site-soft aria-[current=page]:border-site-primary"
                                    >
                                        <span
                                            class="block font-heading text-base font-semibold tracking-wide text-site-heading uppercase"
                                        >
                                            {{ t(child.label) }}
                                        </span>
                                        <span
                                            v-if="t(child.description)"
                                            class="mt-0.5 block text-sm text-site-muted"
                                        >
                                            {{ t(child.description) }}
                                        </span>
                                    </SmartLink>
                                </li>
                            </ul>
                        </template>
                    </li>
                </ul>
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
                    class="inline-flex min-h-11 items-center gap-2 rounded-button border-2 border-site-heading px-3 font-heading text-base font-bold tracking-[0.12em] text-site-heading uppercase lg:hidden"
                    :aria-expanded="mobileOpen"
                    aria-controls="mobile-menu"
                    @click="mobileOpen = !mobileOpen"
                >
                    <X v-if="mobileOpen" class="size-5" aria-hidden="true" />
                    <Menu v-else class="size-5" aria-hidden="true" />
                    {{ mobileOpen ? 'Close' : 'Menu' }}
                </button>
            </div>
        </div>

        <div
            v-show="mobileOpen"
            id="mobile-menu"
            class="max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-site-border bg-site-bg lg:hidden"
        >
            <nav class="site-container flex flex-col py-4" aria-label="Mobile">
                <div
                    v-for="(item, index) in navigation.items"
                    :key="index"
                    class="border-b border-site-border last:border-0"
                >
                    <SmartLink
                        v-if="!item.children?.length"
                        :href="item.url || '#'"
                        :aria-current="
                            matchesUrl(item.url) ? 'page' : undefined
                        "
                        class="flex items-center justify-between py-3.5 font-heading text-2xl font-bold tracking-wide text-site-heading uppercase aria-[current=page]:text-site-primary"
                        @click="mobileOpen = false"
                    >
                        {{ t(item.label) }}
                        <span
                            v-if="matchesUrl(item.url)"
                            class="h-0.5 w-6 bg-site-primary"
                            aria-hidden="true"
                        />
                    </SmartLink>
                    <template v-else>
                        <button
                            type="button"
                            class="flex w-full items-center justify-between py-3.5 font-heading text-2xl font-bold tracking-wide text-site-heading uppercase"
                            :aria-expanded="openSubmenu === index"
                            @click="toggleSubmenu(index)"
                        >
                            {{ t(item.label) }}
                            <ChevronDown
                                :class="
                                    cn(
                                        'size-5 transition-transform motion-reduce:transition-none',
                                        openSubmenu === index && 'rotate-180',
                                    )
                                "
                                aria-hidden="true"
                            />
                        </button>
                        <div
                            v-show="openSubmenu === index"
                            class="mb-3 space-y-1 border-l-2 border-site-primary pl-4"
                        >
                            <SmartLink
                                v-for="child in item.children"
                                :key="child.url ?? t(child.label)"
                                :href="child.url || '#'"
                                :aria-current="
                                    matchesUrl(child.url) ? 'page' : undefined
                                "
                                class="block py-2 text-base text-site-muted aria-[current=page]:font-semibold aria-[current=page]:text-site-heading"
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
                    size="lg"
                    class="mt-5 sm:hidden"
                >
                    {{ t(navigation.cta_label) }}
                </SiteButton>
            </nav>
        </div>
    </header>
</template>
