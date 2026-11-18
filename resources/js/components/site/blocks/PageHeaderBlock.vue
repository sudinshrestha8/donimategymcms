<script setup lang="ts">
import { computed } from 'vue';
import HimalayaArt from '@/components/site/HimalayaArt.vue';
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
        class="relative isolate overflow-hidden bg-site-dark py-20 text-white md:py-28"
    >
        <div class="absolute inset-0 -z-10">
            <img
                v-if="image"
                :src="image"
                alt=""
                class="h-full w-full object-cover"
            />
            <HimalayaArt v-else />
            <div
                class="absolute inset-0 bg-gradient-to-r from-site-dark/90 via-site-dark/70 to-site-dark/30"
            />
        </div>
        <div class="site-container">
            <p
                v-if="t(block.data.eyebrow)"
                v-reveal
                class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-[0.14em] uppercase"
            >
                <span class="size-1.5 rounded-full bg-site-accent" />
                {{ t(block.data.eyebrow) }}
            </p>
            <h1
                v-reveal="80"
                class="max-w-3xl font-heading text-4xl leading-tight font-extrabold tracking-tight text-balance md:text-5xl"
            >
                {{ t(block.data.title) }}
            </h1>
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
