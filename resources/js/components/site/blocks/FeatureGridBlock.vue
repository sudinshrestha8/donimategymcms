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

            <ul
                v-reveal
                :class="
                    cn(
                        'mt-14 grid gap-x-10',
                        gridColumns[block.data.columns] ?? gridColumns['3'],
                    )
                "
            >
                <li
                    v-for="(item, index) in block.data.items"
                    :key="index"
                    class="card-intro"
                    :class="
                        cn(
                            'flex gap-5 border-t-2 py-7',
                            inverted
                                ? 'border-white/15'
                                : 'border-site-heading',
                        )
                    "
                >
                    <DynamicIcon
                        :name="item.icon"
                        :class="
                            cn(
                                'mt-0.5 size-7 shrink-0',
                                inverted
                                    ? 'text-site-primary'
                                    : accent(item.color).text,
                            )
                        "
                    />
                    <div>
                        <h3
                            :class="
                                cn(
                                    'font-heading text-xl leading-tight font-bold tracking-wide uppercase',
                                    inverted
                                        ? 'text-white'
                                        : 'text-site-heading',
                                )
                            "
                        >
                            {{ t(item.title) }}
                        </h3>
                        <p
                            v-if="t(item.text)"
                            :class="
                                cn(
                                    'mt-2 text-sm/relaxed',
                                    inverted
                                        ? 'text-white/70'
                                        : 'text-site-muted',
                                )
                            "
                        >
                            {{ t(item.text) }}
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </SiteSection>
</template>
