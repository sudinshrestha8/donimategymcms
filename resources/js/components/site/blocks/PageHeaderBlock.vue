<script setup lang="ts">
import { computed } from 'vue';
import BrandArt from '@/components/site/BrandArt.vue';
import { useTranslate } from '@/composables/useTranslate';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type PageHeaderData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    image: string | null;
};

const props = defineProps<{ block: RenderedBlock<PageHeaderData> }>();

const { t, mediaUrl } = useTranslate();

const image = computed(() => mediaUrl(props.block.data.image));
</script>

<template>
    <section
        :id="block.settings.anchor || undefined"
        class="relative isolate overflow-hidden bg-site-dark py-20 text-white md:py-32"
    >
        <div class="absolute inset-0 -z-10">
            <img
                v-if="image"
                :src="image"
                alt=""
                class="h-full w-full object-cover"
            />
            <BrandArt v-else />
            <div
                class="absolute inset-0 bg-gradient-to-r from-site-dark/95 via-site-dark/70 to-site-dark/20"
            />
        </div>
        <div class="site-container">
            <p
                v-if="t(block.data.eyebrow)"
                v-reveal
                class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-semibold tracking-[0.18em] uppercase"
            >
                <span class="size-1.5 rounded-full bg-site-accent" />
                {{ t(block.data.eyebrow) }}
            </p>
            <h1
                v-reveal="80"
                class="max-w-4xl font-heading text-5xl leading-[0.95] font-extrabold tracking-tight text-balance text-site-heading uppercase md:text-7xl"
            >
                {{ t(block.data.title) }}
            </h1>
            <span
                v-reveal="110"
                class="mt-6 block h-1 w-24 rounded-full bg-site-primary"
                aria-hidden="true"
            />
            <p
                v-if="t(block.data.subtitle)"
                v-reveal="140"
                class="mt-5 max-w-2xl text-lg text-white/80"
            >
                {{ t(block.data.subtitle) }}
            </p>
        </div>
    </section>
</template>
