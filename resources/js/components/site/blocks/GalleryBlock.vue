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
                v-reveal
                class="mt-14 grid auto-rows-[15rem] grid-cols-2 gap-3 sm:auto-rows-[18rem] sm:gap-4 lg:grid-cols-3"
            >
                <figure
                    v-for="(photo, index) in block.data.photos"
                    :key="index"
                    class="card-intro"
                    :class="
                        cn(
                            'group relative overflow-hidden rounded-card bg-site-soft',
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
                        class="absolute bottom-3 left-3 bg-site-dark px-3 py-1.5 font-heading text-sm font-semibold tracking-[0.14em] text-white uppercase"
                    >
                        {{ t(photo.caption) }}
                    </figcaption>
                </figure>
            </div>
        </div>
    </SiteSection>
</template>
