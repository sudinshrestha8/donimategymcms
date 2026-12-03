<script setup lang="ts">
import CoverImage from '@/components/site/CoverImage.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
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

            <div
                class="mt-14 grid auto-rows-[15rem] grid-cols-2 gap-3 sm:auto-rows-[18rem] sm:gap-4 lg:grid-cols-3"
            >
                <figure
                    v-for="(photo, index) in block.data.photos"
                    :key="index"
                    v-reveal="(index % 3) * 90"
                    :class="
                        cn(
                            'group relative overflow-hidden rounded-card border border-site-border/80 bg-site-surface shadow-card transition duration-300 hover:border-site-primary/60 hover:shadow-card-hover',
                            index % 5 === 0 && 'row-span-2',
                        )
                    "
                >
                    <CoverImage
                        :src="photo.image"
                        :alt="t(photo.alt_text)"
                        class="h-full w-full"
                    />
                    <figcaption
                        v-if="t(photo.caption)"
                        class="absolute inset-x-0 bottom-0 translate-y-2 bg-linear-to-t from-black/90 via-black/60 to-transparent px-5 pt-12 pb-4 font-heading text-lg font-semibold tracking-wide text-white uppercase opacity-90 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100"
                    >
                        {{ t(photo.caption) }}
                    </figcaption>
                </figure>
            </div>
        </div>
    </SiteSection>
</template>
