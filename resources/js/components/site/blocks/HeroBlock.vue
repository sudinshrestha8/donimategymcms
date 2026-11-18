<script setup lang="ts">
import { computed } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import HimalayaArt from '@/components/site/HimalayaArt.vue';
import SiteButton from '@/components/site/SiteButton.vue';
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
    image: string | null;
    variant: 'split' | 'centered';
    highlights: {
        icon: string | null;
        title: TranslatableValue;
        text: TranslatableValue;
    }[];
};

const props = defineProps<{ block: RenderedBlock<HeroData> }>();

const { t, mediaUrl } = useTranslate();

const data = computed(() => props.block.data);
const image = computed(() => mediaUrl(data.value.image));
const centered = computed(() => data.value.variant === 'centered');
const taglineParts = computed(() =>
    t(data.value.tagline)
        .split('|')
        .map((part) => part.trim())
        .filter(Boolean),
);
</script>

<template>
    <section
        :id="block.settings.anchor || undefined"
        :class="
            cn(
                'relative isolate overflow-hidden',
                centered ? 'bg-site-dark text-white' : 'bg-site-soft',
                block.settings.hide_on_mobile && 'hidden md:block',
            )
        "
    >
        <div
            :class="
                cn(
                    'absolute inset-0 -z-10',
                    !centered && 'lg:left-auto lg:w-[56%]',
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
            <HimalayaArt v-else />
            <div
                :class="
                    cn(
                        'absolute inset-0',
                        centered
                            ? 'bg-site-dark/70'
                            : 'bg-site-soft/90 lg:bg-transparent lg:bg-linear-to-r lg:from-site-soft lg:via-site-soft/30 lg:to-transparent',
                    )
                "
            />
        </div>

        <div
            :class="
                cn(
                    'site-container relative grid gap-12 pt-16 pb-28 md:pt-24 lg:pb-36',
                    centered ? 'text-center' : 'lg:grid-cols-12',
                )
            "
        >
            <div
                :class="
                    cn(
                        centered
                            ? 'mx-auto max-w-3xl'
                            : 'lg:col-span-7 xl:col-span-6',
                    )
                "
            >
                <p
                    v-if="t(data.eyebrow)"
                    v-reveal
                    :class="
                        cn(
                            'mb-6 inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-semibold tracking-[0.12em] uppercase',
                            centered
                                ? 'border-white/20 bg-white/10 text-white'
                                : 'border-site-primary/15 bg-white text-site-primary shadow-sm',
                        )
                    "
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
                    :class="
                        cn(
                            'font-heading text-4xl leading-[1.1] font-extrabold tracking-tight text-balance sm:text-5xl lg:text-[3.5rem]',
                            centered ? 'text-white' : 'text-site-primary-dark',
                        )
                    "
                >
                    {{ t(data.headline) }}
                    <span
                        v-if="t(data.highlight)"
                        class="bg-gradient-to-r from-site-accent to-site-accent/80 bg-clip-text text-transparent"
                    >
                        {{ t(data.highlight) }}
                    </span>
                </h1>

                <p
                    v-if="taglineParts.length"
                    v-reveal="140"
                    :class="
                        cn(
                            'mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 font-heading text-sm font-semibold tracking-[0.2em] uppercase',
                            centered
                                ? 'justify-center text-white/80'
                                : 'text-site-secondary',
                        )
                    "
                >
                    <template v-for="(part, index) in taglineParts" :key="part">
                        <span
                            v-if="index > 0"
                            class="size-1.5 rounded-full bg-site-accent"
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
                            'mt-6 max-w-2xl text-lg leading-relaxed text-pretty',
                            centered
                                ? 'mx-auto text-white/80'
                                : 'text-site-muted',
                        )
                    "
                >
                    {{ t(data.description) }}
                </p>

                <div
                    v-reveal="260"
                    :class="
                        cn(
                            'mt-9 flex flex-wrap gap-4',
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
                        :variant="centered ? 'outline-light' : 'outline'"
                        size="lg"
                    >
                        {{ t(data.secondary_cta_label) }}
                    </SiteButton>
                </div>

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
                        class="flex items-start gap-3 rounded-card border border-white/60 bg-white/90 p-4 shadow-card backdrop-blur"
                    >
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-site-primary/10 text-site-primary"
                        >
                            <DynamicIcon :name="item.icon" class="size-5" />
                        </span>
                        <span>
                            <span
                                class="block font-heading text-sm font-semibold text-site-ink"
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
        </div>

        <svg
            class="absolute inset-x-0 bottom-0 h-16 w-full text-white md:h-24"
            viewBox="0 0 1440 120"
            preserveAspectRatio="none"
            aria-hidden="true"
        >
            <path
                fill="currentColor"
                d="M0 120V80l120-28 140 40 180-62 160 54 150-46 170 50 190-70 150 44 180-36v94Z"
            />
        </svg>
    </section>
</template>
