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
const onRed = computed(() => !image.value && props.block.data.style !== 'dark');

const styles: Record<string, string> = {
    gradient: 'bg-site-primary',
    accent: 'bg-site-accent',
    dark: 'hatch bg-site-dark',
};
</script>

<template>
    <SiteSection :settings="block.settings">
        <div class="site-container">
            <div
                v-reveal
                :class="
                    cn(
                        'relative isolate overflow-hidden rounded-card px-7 py-12 text-white md:px-14 md:py-16',
                        image
                            ? 'bg-site-dark'
                            : (styles[block.data.style] ?? styles.gradient),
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
                        class="absolute inset-0 bg-site-dark/80 lg:bg-transparent lg:bg-linear-to-r lg:from-site-dark lg:via-site-dark/85 lg:to-site-dark/50"
                    />
                </div>

                <div class="grid items-end gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <p
                            v-if="t(block.data.eyebrow)"
                            class="mb-4 font-heading text-sm font-semibold tracking-[0.22em] text-white/75 uppercase"
                        >
                            {{ t(block.data.eyebrow) }}
                        </p>
                        <h2
                            class="font-heading text-title font-extrabold text-balance uppercase"
                        >
                            {{ t(block.data.title) }}
                        </h2>
                        <p
                            v-if="t(block.data.text)"
                            class="mt-5 max-w-2xl text-lg/relaxed text-white/85"
                        >
                            {{ t(block.data.text) }}
                        </p>
                    </div>
                    <div
                        class="flex flex-wrap gap-3 lg:col-span-4 lg:justify-end"
                    >
                        <SiteButton
                            v-if="
                                block.data.primary_cta_url &&
                                t(block.data.primary_cta_label)
                            "
                            :href="block.data.primary_cta_url"
                            :variant="onRed ? 'light' : 'accent'"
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
