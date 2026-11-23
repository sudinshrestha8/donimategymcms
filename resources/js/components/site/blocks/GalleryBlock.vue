<script setup lang="ts">
import CoverImage from '@/components/site/CoverImage.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type GalleryData = SectionHeadingData & {
    photos:
        | {
              image: string;
              alt_text: TranslatableValue;
              caption?: TranslatableValue;
          }[]
        | null;
};

defineProps<{ block: RenderedBlock<GalleryData> }>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection
        v-if="block.data.photos?.length"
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

            <div class="mt-14 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                <figure
                    v-for="(photo, index) in block.data.photos"
                    :key="index"
                    class="group overflow-hidden rounded-card border border-site-border/80 bg-white text-site-ink shadow-card"
                >
                    <CoverImage
                        :src="photo.image"
                        :alt="t(photo.alt_text)"
                        class="aspect-4/3"
                    />
                    <figcaption
                        v-if="t(photo.caption)"
                        class="px-6 py-4 text-sm leading-relaxed text-site-muted"
                    >
                        {{ t(photo.caption) }}
                    </figcaption>
                </figure>
            </div>
        </div>
    </SiteSection>
</template>
