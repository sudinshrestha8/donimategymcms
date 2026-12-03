<script setup lang="ts">
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { accent, gridColumns } from '@/lib/accents';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type FeatureGridData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    columns: string;
    items: {
        icon: string | null;
        color: string;
        title: TranslatableValue;
        text: TranslatableValue;
    }[];
};

defineProps<{ block: RenderedBlock<FeatureGridData> }>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection :settings="block.settings" v-slot="{ inverted }">
        <div class="site-container">
            <SectionHeading
                :eyebrow="block.data.eyebrow"
                :title="block.data.title"
                :subtitle="block.data.subtitle"
                :inverted="inverted"
            />

            <div
                :class="
                    cn(
                        'mt-14 grid gap-6',
                        gridColumns[block.data.columns] ?? gridColumns['3'],
                    )
                "
            >
                <div
                    v-for="(item, index) in block.data.items"
                    :key="index"
                    v-reveal="index * 70"
                    :class="
                        cn(
                            'group flex gap-5 rounded-card border p-6 transition duration-300 hover:-translate-y-0.5',
                            inverted
                                ? 'border-white/10 bg-white/5 hover:bg-white/10'
                                : 'border-site-border/80 bg-site-surface shadow-card hover:border-site-primary/60 hover:shadow-card-hover',
                        )
                    "
                >
                    <span
                        :class="
                            cn(
                                'flex size-12 shrink-0 items-center justify-center rounded-xl',
                                inverted
                                    ? 'bg-white/10 text-site-accent'
                                    : accent(item.color).tile,
                            )
                        "
                    >
                        <DynamicIcon :name="item.icon" class="size-6" />
                    </span>
                    <div>
                        <h3
                            :class="
                                cn(
                                    'font-heading text-xl font-bold tracking-wide uppercase',
                                    inverted ? 'text-white' : 'text-site-ink',
                                )
                            "
                        >
                            {{ t(item.title) }}
                        </h3>
                        <p
                            v-if="t(item.text)"
                            :class="
                                cn(
                                    'mt-2 text-sm leading-relaxed',
                                    inverted
                                        ? 'text-white/70'
                                        : 'text-site-muted',
                                )
                            "
                        >
                            {{ t(item.text) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </SiteSection>
</template>
