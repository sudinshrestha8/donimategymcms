<script setup lang="ts">
import BlockRenderer from '@/components/site/BlockRenderer.vue';
import SeoHead from '@/components/site/SeoHead.vue';
import type { RenderedBlock, Translatable } from '@/types/cms';

defineProps<{
    page: {
        id: number;
        title: Translatable;
        slug: string;
        is_home: boolean;
        seo: {
            title?: Translatable;
            description?: Translatable;
        };
    };
    blocks: RenderedBlock[];
}>();
</script>

<template>
    <div>
        <SeoHead
            :title="
                page.seo.title?.en
                    ? page.seo.title
                    : page.is_home
                      ? null
                      : page.title
            "
            :description="page.seo.description"
        />
        <BlockRenderer :blocks="blocks" />
    </div>
</template>
