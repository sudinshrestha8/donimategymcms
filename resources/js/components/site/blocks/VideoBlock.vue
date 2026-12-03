<script setup lang="ts">
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type Video = {
    title: TranslatableValue;
    description?: TranslatableValue;
    embed_url: string;
};

defineProps<{
    block: RenderedBlock<SectionHeadingData, { videos: Video[] }>;
}>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection
        v-if="block.resolved.videos.length"
        :settings="block.settings"
        v-slot="{ inverted }"
    >
        <div class="site-container">
            <SectionHeading
                :eyebrow="block.data.eyebrow"
                :title="block.data.title"
                :subtitle="block.data.subtitle"
                :inverted="inverted"
            />

            <div class="mt-14 grid gap-7 md:grid-cols-2">
                <article
                    v-for="(video, index) in block.resolved.videos"
                    :key="index"
                    class="overflow-hidden rounded-card border border-site-border/80 bg-site-surface text-site-ink shadow-card"
                >
                    <iframe
                        :src="video.embed_url"
                        :title="t(video.title)"
                        class="block aspect-video w-full bg-site-dark"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allow="encrypted-media; picture-in-picture"
                        allowfullscreen
                    />
                    <div class="p-6">
                        <h3
                            class="font-heading text-xl leading-snug font-bold tracking-wide uppercase"
                        >
                            {{ t(video.title) }}
                        </h3>
                        <p
                            v-if="t(video.description)"
                            class="mt-3 text-sm leading-relaxed whitespace-pre-line text-site-muted"
                        >
                            {{ t(video.description) }}
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </SiteSection>
</template>
