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
                class="relative overflow-hidden rounded-[calc(var(--site-radius)*1.5)] bg-gradient-to-br from-site-primary to-site-primary-dark px-6 py-12 shadow-card-hover md:px-12 md:py-14"
            >
                <div
                    class="pointer-events-none absolute -top-24 -left-24 size-72 rounded-full bg-white/10 blur-2xl"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute -right-20 -bottom-28 size-80 rounded-full bg-site-accent/25 blur-3xl"
                    aria-hidden="true"
                />
                <h2
                    v-if="t(block.data.title)"
                    class="relative mb-10 text-center font-heading text-2xl font-bold text-white md:text-3xl"
                >
                    {{ t(block.data.title) }}
                </h2>
                <div
                    :class="
                        cn(
                            'relative grid grid-cols-2 gap-y-10 md:divide-x md:divide-white/15',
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
