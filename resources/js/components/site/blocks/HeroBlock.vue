<script setup lang="ts">
import { computed } from 'vue';
import BrandArt from '@/components/site/BrandArt.vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteEyebrow from '@/components/site/SiteEyebrow.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type HeroData = {
    eyebrow: TranslatableValue;
    headline: TranslatableValue;
    highlight: TranslatableValue;
    tagline: TranslatableValue;
    description: TranslatableValue;
    primary_cta_label: TranslatableValue;
    primary_cta_url: string | null;
    secondary_cta_label: TranslatableValue;
    secondary_cta_url: string | null;
    phone: string | null;
    image: string | null;
    variant: 'split' | 'full_width' | 'centered';
    highlights: {
        icon: string | null;
        title: TranslatableValue;
        text: TranslatableValue;
    }[];
};

const props = defineProps<{ block: RenderedBlock<HeroData> }>();

const { t, mediaUrl } = useTranslate();
const { site } = useSite();

const data = computed(() => props.block.data);
const image = computed(() => mediaUrl(data.value.image));
const logo = computed(() => mediaUrl(site.value.logo));
const centered = computed(() => data.value.variant === 'centered');
const splitImage = computed(
    () => data.value.variant === 'split' && Boolean(image.value),
);
const showLogoArt = computed(
    () => !centered.value && !image.value && Boolean(logo.value),
);
const taglineParts = computed(() =>
    t(data.value.tagline)
        .split('|')
        .map((part) => part.trim())
        .filter(Boolean),
);
const phoneHref = computed(() =>
    data.value.phone ? `tel:${data.value.phone.replace(/[^\d+]/g, '')}` : null,
);
</script>

<template>
    <section
        :id="block.settings.anchor || undefined"
        :class="
            cn(
                'relative isolate overflow-hidden bg-site-bg text-site-ink',
                block.settings.hide_on_mobile && 'hidden md:block',
            )
        "
    >
        <div
            v-if="image || !showLogoArt"
            :class="
                cn(
                    'absolute inset-0 -z-10',
                    splitImage && 'lg:left-auto lg:w-[55%]',
                )
            "
        >
            <img
                v-if="image"
                :src="image"
                alt=""
                class="h-full w-full object-cover"
                fetchpriority="high"
            />
            <BrandArt v-else />
            <div
                v-if="image"
                :class="
                    cn(
                        'absolute inset-0',
                        centered && 'bg-site-bg/80',
                        !centered &&
                            splitImage &&
                            'bg-site-bg/85 lg:bg-transparent lg:bg-linear-to-r lg:from-site-bg lg:to-transparent lg:to-40%',
                        !centered &&
                            !splitImage &&
                            'bg-linear-to-r from-site-bg via-site-bg/85 to-site-bg/20',
                    )
                "
            />
        </div>

        <div
            :class="
                cn(
                    'site-container grid items-center gap-14 pt-14 pb-16 md:pt-20 md:pb-24 lg:gap-16',
                    centered ? 'text-center' : 'lg:grid-cols-12',
                )
            "
        >
            <div :class="cn(centered ? 'mx-auto max-w-4xl' : 'lg:col-span-7')">
                <SiteEyebrow v-if="t(data.eyebrow)" :centered="centered">
                    {{ t(data.eyebrow) }}
                </SiteEyebrow>

                <h1
                    class="font-heading text-display font-extrabold text-balance text-site-heading uppercase"
                >
                    {{ t(data.headline) }}
                    <span v-if="t(data.highlight)" class="text-site-primary">
                        {{ t(data.highlight) }}
                    </span>
                </h1>

                <p
                    v-if="taglineParts.length"
                    :class="
                        cn(
                            'mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 font-heading text-lg font-semibold tracking-[0.18em] text-site-heading uppercase',
                            centered && 'justify-center',
                        )
                    "
                >
                    <template v-for="(part, index) in taglineParts" :key="part">
                        <span
                            v-if="index > 0"
                            class="text-site-primary"
                            aria-hidden="true"
                        >
                            /
                        </span>
                        <span>{{ part }}</span>
                    </template>
                </p>

                <p
                    v-if="t(data.description)"
                    :class="
                        cn(
                            'mt-6 max-w-xl text-lg/relaxed text-pretty text-site-muted',
                            centered && 'mx-auto',
                        )
                    "
                >
                    {{ t(data.description) }}
                </p>

                <div
                    :class="
                        cn(
                            'mt-9 flex flex-wrap items-center gap-3',
                            centered && 'justify-center',
                        )
                    "
                >
                    <SiteButton
                        v-if="data.primary_cta_url && t(data.primary_cta_label)"
                        :href="data.primary_cta_url"
                        variant="accent"
                        size="lg"
                        arrow
                    >
                        {{ t(data.primary_cta_label) }}
                    </SiteButton>
                    <SiteButton
                        v-if="
                            data.secondary_cta_url &&
                            t(data.secondary_cta_label)
                        "
                        :href="data.secondary_cta_url"
                        variant="outline"
                        size="lg"
                    >
                        {{ t(data.secondary_cta_label) }}
                    </SiteButton>
                </div>

                <p
                    v-if="phoneHref"
                    :class="
                        cn(
                            'mt-8 flex flex-wrap items-baseline gap-x-3 text-site-muted',
                            centered && 'justify-center',
                        )
                    "
                >
                    <span class="text-sm tracking-[0.2em] uppercase">
                        Call us
                    </span>
                    <a
                        :href="phoneHref"
                        class="font-heading text-2xl font-bold tracking-wider text-site-heading underline decoration-site-primary decoration-2 underline-offset-6 transition-colors hover:text-site-primary"
                    >
                        {{ data.phone }}
                    </a>
                </p>
            </div>

            <div
                v-if="showLogoArt"
                class="card-intro relative hidden lg:col-span-5 lg:block"
            >
                <div
                    class="absolute inset-0 translate-x-4 translate-y-4 rounded-card bg-site-primary"
                    aria-hidden="true"
                />
                <div
                    class="hatch relative flex aspect-4/5 flex-col justify-between rounded-card bg-site-dark p-8 text-white xl:p-10"
                >
                    <p
                        class="font-heading text-sm font-semibold tracking-[0.25em] text-white/60 uppercase"
                    >
                        {{ t(site.company_name) }}
                    </p>
                    <img
                        :src="logo ?? undefined"
                        :alt="t(site.company_name)"
                        class="mx-auto w-4/5 max-w-sm rounded-full object-contain"
                    />
                    <div
                        v-if="t(site.working_hours)"
                        class="border-t border-white/15 pt-5"
                    >
                        <p
                            class="font-heading text-sm font-semibold tracking-[0.25em] text-white/60 uppercase"
                        >
                            Opening hours
                        </p>
                        <p class="mt-1 text-sm whitespace-pre-line text-white">
                            {{ t(site.working_hours) }}
                        </p>
                    </div>
                    <span
                        v-else
                        class="h-1 w-16 bg-site-primary"
                        aria-hidden="true"
                    />
                </div>
            </div>
        </div>

        <div
            v-if="data.highlights?.length"
            class="border-t border-site-border bg-site-bg/90"
        >
            <ul
                :class="
                    cn(
                        'site-container grid divide-y divide-site-border sm:divide-x sm:divide-y-0',
                        data.highlights.length === 2 && 'sm:grid-cols-2',
                        data.highlights.length === 3 && 'sm:grid-cols-3',
                        data.highlights.length >= 4 &&
                            'sm:grid-cols-2 sm:divide-x-0 lg:grid-cols-4 lg:divide-x',
                    )
                "
            >
                <li
                    v-for="(item, index) in data.highlights"
                    :key="index"
                    class="card-intro flex items-start gap-4 py-6 sm:px-6 sm:first:pl-0"
                >
                    <DynamicIcon
                        :name="item.icon"
                        class="mt-1 size-6 shrink-0 text-site-primary"
                        aria-hidden="true"
                    />
                    <span>
                        <span
                            class="block font-heading text-xl leading-tight font-bold tracking-wide text-site-heading uppercase"
                        >
                            {{ t(item.title) }}
                        </span>
                        <span
                            v-if="t(item.text)"
                            class="mt-1 block text-sm text-site-muted"
                        >
                            {{ t(item.text) }}
                        </span>
                    </span>
                </li>
            </ul>
        </div>
    </section>
</template>
