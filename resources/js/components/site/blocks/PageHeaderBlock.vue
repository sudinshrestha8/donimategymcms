<script setup lang="ts">
import { computed } from 'vue';
import SiteEyebrow from '@/components/site/SiteEyebrow.vue';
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
        class="hatch relative isolate overflow-hidden border-b-4 border-site-primary bg-site-dark pt-20 pb-16 text-white md:pt-28 md:pb-20"
    >
        <div v-if="image" class="absolute inset-0 -z-10">
            <img
                :src="image"
                alt=""
                class="h-full w-full object-cover"
                fetchpriority="high"
            />
            <div
                class="absolute inset-0 bg-linear-to-r from-site-dark via-site-dark/85 to-site-dark/40"
            />
        </div>
        <div class="site-container">
            <SiteEyebrow v-if="t(block.data.eyebrow)" inverted>
                {{ t(block.data.eyebrow) }}
            </SiteEyebrow>
            <h1
                class="max-w-5xl font-heading text-page font-extrabold text-balance uppercase"
            >
                {{ t(block.data.title) }}
            </h1>
            <p
                v-if="t(block.data.subtitle)"
                class="mt-6 max-w-2xl text-lg/relaxed text-pretty text-white/75"
            >
                {{ t(block.data.subtitle) }}
            </p>
        </div>
    </section>
</template>
