<script setup lang="ts">
import type { Component } from 'vue';
import BrandCardsBlock from '@/components/site/blocks/BrandCardsBlock.vue';
import ClientLogosBlock from '@/components/site/blocks/ClientLogosBlock.vue';
import CtaBannerBlock from '@/components/site/blocks/CtaBannerBlock.vue';
import FeatureCardsBlock from '@/components/site/blocks/FeatureCardsBlock.vue';
import FeatureGridBlock from '@/components/site/blocks/FeatureGridBlock.vue';
import GalleryBlock from '@/components/site/blocks/GalleryBlock.vue';
import HeroBlock from '@/components/site/blocks/HeroBlock.vue';
import ImageTextBlock from '@/components/site/blocks/ImageTextBlock.vue';
import NewsFeedBlock from '@/components/site/blocks/NewsFeedBlock.vue';
import PageHeaderBlock from '@/components/site/blocks/PageHeaderBlock.vue';
import ProjectShowcaseBlock from '@/components/site/blocks/ProjectShowcaseBlock.vue';
import RichTextBlock from '@/components/site/blocks/RichTextBlock.vue';
import StaffBlock from '@/components/site/blocks/StaffBlock.vue';
import StatsBlock from '@/components/site/blocks/StatsBlock.vue';
import VideoBlock from '@/components/site/blocks/VideoBlock.vue';
import type { RenderedBlock } from '@/types/cms';

defineProps<{
    blocks: RenderedBlock[];
}>();

const components: Record<string, Component> = {
    hero: HeroBlock,
    page_header: PageHeaderBlock,
    feature_cards: FeatureCardsBlock,
    image_text: ImageTextBlock,
    brand_cards: BrandCardsBlock,
    stats: StatsBlock,
    project_showcase: ProjectShowcaseBlock,
    feature_grid: FeatureGridBlock,
    client_logos: ClientLogosBlock,
    news_feed: NewsFeedBlock,
    gallery: GalleryBlock,
    staff: StaffBlock,
    video: VideoBlock,
    cta_banner: CtaBannerBlock,
    rich_text: RichTextBlock,
};
</script>

<template>
    <div>
        <template v-for="(block, index) in blocks" :key="block.id ?? index">
            <component
                :is="components[block.type]"
                v-if="components[block.type]"
                :block="block"
            />
        </template>
    </div>
</template>
