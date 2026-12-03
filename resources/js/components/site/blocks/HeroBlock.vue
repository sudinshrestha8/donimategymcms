<script setup lang="ts">
import { Phone } from '@lucide/vue';
import { computed } from 'vue';
import BrandArt from '@/components/site/BrandArt.vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SiteButton from '@/components/site/SiteButton.vue';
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
            :class="
                cn(
                    'absolute inset-0 -z-10',
                    splitImage && 'lg:left-auto lg:w-[62%]',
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
                :class="
                    cn(
                        'absolute inset-0',
                        centered && 'bg-site-bg/70',
                        !centered &&
                            splitImage &&
                            'bg-site-bg/80 lg:bg-transparent lg:bg-linear-to-r lg:from-site-bg lg:via-site-bg/40 lg:to-transparent',
                        !centered &&
                            !splitImage &&
                            'bg-linear-to-r from-site-bg/95 via-site-bg/70 to-site-bg/10',
                    )
                "
            />
        </div>

        <div
            :class="
                cn(
                    'site-container relative grid items-center gap-12 pt-16 pb-24 md:pt-24 md:pb-32 lg:pb-40',
                    centered ? 'text-center' : 'lg:grid-cols-12',
                )
            "
        >
            <div
                :class="
                    cn(
                        centered
                            ? 'mx-auto max-w-4xl'
                            : 'lg:col-span-7 xl:col-span-7',
                    )
                "
            >
                <p
                    v-if="t(data.eyebrow)"
                    v-reveal
                    class="mb-6 inline-flex items-center gap-2 rounded-full border border-site-primary/25 bg-site-primary/10 px-4 py-1.5 text-xs font-semibold tracking-[0.18em] text-site-primary uppercase"
                >
                    <span class="relative flex size-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-site-accent opacity-60 motion-reduce:hidden"
                        />
                        <span
                            class="relative inline-flex size-2 rounded-full bg-site-accent"
                        />
                    </span>
                    {{ t(data.eyebrow) }}
                </p>

                <h1
                    v-reveal="80"
                    class="font-heading text-5xl leading-[0.95] font-extrabold tracking-tight text-balance text-site-heading uppercase sm:text-6xl lg:text-[5.5rem]"
                >
                    {{ t(data.headline) }}
                    <span
                        v-if="t(data.highlight)"
                        class="bg-linear-to-r from-site-accent to-site-primary bg-clip-text text-transparent"
                    >
                        {{ t(data.highlight) }}
                    </span>
                </h1>

                <p
                    v-if="taglineParts.length"
                    v-reveal="140"
                    :class="
                        cn(
                            'mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 font-heading text-base font-semibold tracking-[0.25em] text-site-accent uppercase',
                            centered && 'justify-center',
                        )
                    "
                >
                    <template v-for="(part, index) in taglineParts" :key="part">
                        <span
                            v-if="index > 0"
                            class="size-1.5 rounded-full bg-site-primary"
                            aria-hidden="true"
                        />
                        <span>{{ part }}</span>
                    </template>
                </p>

                <p
                    v-if="t(data.description)"
                    v-reveal="200"
                    :class="
                        cn(
                            'mt-6 max-w-2xl text-lg leading-relaxed text-pretty text-site-muted',
                            centered && 'mx-auto',
                        )
                    "
                >
                    {{ t(data.description) }}
                </p>

                <div
                    v-reveal="260"
                    :class="
                        cn(
                            'mt-9 flex flex-wrap items-center gap-4',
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

                <a
                    v-if="phoneHref"
                    v-reveal="300"
                    :href="phoneHref"
                    :class="
                        cn(
                            'group mt-7 inline-flex items-center gap-3 text-site-ink transition hover:text-site-primary',
                            centered && 'justify-center',
                        )
                    "
                >
                    <span
                        class="flex size-11 items-center justify-center rounded-full bg-site-primary/20 text-site-accent ring-1 ring-site-primary/40 transition group-hover:bg-site-primary group-hover:text-white"
                    >
                        <Phone class="size-5" />
                    </span>
                    <span class="text-left">
                        <span
                            class="block text-xs tracking-[0.2em] text-site-muted uppercase"
                        >
                            Call us
                        </span>
                        <span
                            class="block font-heading text-2xl font-bold tracking-wider"
                        >
                            {{ data.phone }}
                        </span>
                    </span>
                </a>

                <div
                    v-if="data.highlights?.length"
                    :class="
                        cn(
                            'mt-12 grid gap-4 sm:grid-cols-2',
                            data.highlights.length > 2 && 'xl:grid-cols-3',
                            centered && 'text-left',
                        )
                    "
                >
                    <div
                        v-for="(item, index) in data.highlights"
                        :key="index"
                        v-reveal="320 + index * 80"
                        class="flex items-start gap-3 rounded-card border border-site-border bg-site-surface p-4 shadow-card transition duration-300 hover:-translate-y-1 hover:border-site-primary/50"
                    >
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <DynamicIcon :name="item.icon" class="size-5" />
                        </span>
                        <span>
                            <span
                                class="block font-heading text-lg leading-tight font-bold tracking-wide text-site-heading uppercase"
                            >
                                {{ t(item.title) }}
                            </span>
                            <span
                                v-if="t(item.text)"
                                class="mt-0.5 block text-xs text-site-muted"
                            >
                                {{ t(item.text) }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <div
                v-if="showLogoArt"
                v-reveal="200"
                class="relative hidden items-center justify-center lg:col-span-5 lg:flex"
            >
                <div
                    class="absolute size-[26rem] rounded-full bg-site-primary/15 blur-3xl"
                    aria-hidden="true"
                />
                <img
                    :src="logo ?? undefined"
                    :alt="t(site.company_name)"
                    class="animate-float relative size-80 rounded-full object-contain shadow-2xl ring-1 shadow-site-primary/25 ring-site-border xl:size-96"
                />
            </div>
        </div>

        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-site-bg to-transparent"
            aria-hidden="true"
        />
    </section>
</template>
