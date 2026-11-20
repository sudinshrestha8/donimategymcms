<script setup lang="ts">
import { computed } from 'vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type CtaBannerData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    text: TranslatableValue;
    primary_cta_label: TranslatableValue;
    primary_cta_url: string | null;
    secondary_cta_label: TranslatableValue;
    secondary_cta_url: string | null;
    style: 'gradient' | 'accent' | 'dark';
    image: string | null;
};

const props = defineProps<{ block: RenderedBlock<CtaBannerData> }>();

const { t, mediaUrl } = useTranslate();

const image = computed(() => mediaUrl(props.block.data.image));

const styles: Record<string, string> = {
    gradient:
        'bg-gradient-to-br from-site-primary via-site-primary-dark to-site-dark',
    accent: 'bg-gradient-to-br from-site-accent to-site-accent/80',
    dark: 'bg-site-dark',
};
</script>

<template>
    <SiteSection :settings="block.settings">
        <div class="site-container">
            <div
                v-reveal
                :class="
                    cn(
                        'relative isolate overflow-hidden rounded-[calc(var(--site-radius)*1.5)] px-7 py-14 text-white shadow-card-hover md:px-14 md:py-16',
                        styles[block.data.style] ?? styles.gradient,
                    )
                "
            >
                <div
                    v-if="image"
                    class="pointer-events-none absolute inset-0 -z-10"
                    aria-hidden="true"
                >
                    <img
                        :src="image"
                        alt=""
                        class="size-full object-cover"
                        loading="lazy"
                    />
                    <div
                        class="absolute inset-0 bg-site-dark/75 lg:bg-transparent lg:bg-linear-to-r lg:from-site-dark/90 lg:via-site-dark/75 lg:to-site-dark/60"
                    />
                </div>
                <template v-else>
                    <svg
                        class="absolute inset-x-0 bottom-0 -z-10 h-2/3 w-full text-white/[0.06]"
                        viewBox="0 0 1200 300"
                        preserveAspectRatio="none"
                        aria-hidden="true"
                    >
                        <path
                            fill="currentColor"
                            d="M0 300V180l150-90 120 70 180-130 160 120 140-80 170 100 140-70 140 60v140Z"
                        />
                    </svg>
                    <div
                        class="pointer-events-none absolute -top-20 -right-20 -z-10 size-72 rounded-full bg-site-accent/30 blur-3xl"
                        aria-hidden="true"
                    />
                </template>

                <div class="grid items-center gap-10 lg:grid-cols-12">
                    <div :class="image ? 'lg:col-span-7' : 'lg:col-span-8'">
                        <p
                            v-if="t(block.data.eyebrow)"
                            class="mb-3 text-xs font-semibold tracking-[0.18em] text-white/70 uppercase"
                        >
                            {{ t(block.data.eyebrow) }}
                        </p>
                        <h2
                            class="font-heading text-3xl leading-tight font-bold text-balance md:text-4xl"
                        >
                            {{ t(block.data.title) }}
                        </h2>
                        <p
                            v-if="t(block.data.text)"
                            class="mt-4 max-w-2xl text-lg text-white/80"
                        >
                            {{ t(block.data.text) }}
                        </p>
                    </div>
                    <div
                        :class="
                            cn(
                                'flex flex-wrap gap-4',
                                image
                                    ? 'lg:col-span-5'
                                    : 'lg:col-span-4 lg:justify-end',
                            )
                        "
                    >
                        <SiteButton
                            v-if="
                                block.data.primary_cta_url &&
                                t(block.data.primary_cta_label)
                            "
                            :href="block.data.primary_cta_url"
                            :variant="
                                block.data.style === 'accent'
                                    ? 'light'
                                    : 'accent'
                            "
                            size="lg"
                            arrow
                        >
                            {{ t(block.data.primary_cta_label) }}
                        </SiteButton>
                        <SiteButton
                            v-if="
                                block.data.secondary_cta_url &&
                                t(block.data.secondary_cta_label)
                            "
                            :href="block.data.secondary_cta_url"
                            variant="outline-light"
                            size="lg"
                        >
                            {{ t(block.data.secondary_cta_label) }}
                        </SiteButton>
                    </div>
                </div>
            </div>
        </div>
    </SiteSection>
</template>
