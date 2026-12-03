<script setup lang="ts">
import SiteSection from '@/components/site/SiteSection.vue';
import StatItem from '@/components/site/blocks/StatItem.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type StatsData = {
    title: TranslatableValue;
    items: {
        value: number;
        suffix: string | null;
        label: TranslatableValue;
        description: TranslatableValue;
    }[];
};

defineProps<{ block: RenderedBlock<StatsData> }>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection :settings="block.settings">
        <div class="site-container">
            <div
                v-reveal
                class="hatch rounded-card border-b-4 border-site-primary bg-site-dark px-6 py-10 md:px-12 md:py-12"
            >
                <h2
                    v-if="t(block.data.title)"
                    class="mb-10 font-heading text-2xl font-bold tracking-wide text-white uppercase md:text-3xl"
                >
                    {{ t(block.data.title) }}
                </h2>
                <div
                    :class="
                        cn(
                            'grid grid-cols-2 gap-x-6 gap-y-10',
                            block.data.items.length === 3 && 'md:grid-cols-3',
                            block.data.items.length >= 4 && 'md:grid-cols-4',
                        )
                    "
                >
                    <StatItem
                        v-for="(item, index) in block.data.items"
                        :key="index"
                        :value="item.value"
                        :suffix="item.suffix"
                        :label="t(item.label)"
                        :description="t(item.description)"
                    />
                </div>
            </div>
        </div>
    </SiteSection>
</template>
