<script setup lang="ts">
import { ArrowRight, CircleCheck } from '@lucide/vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useTranslate } from '@/composables/useTranslate';
import { accent, gridColumns, splitLines } from '@/lib/accents';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type FeatureCardsData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    columns: string;
    cards: {
        icon: string | null;
        color: string;
        title: TranslatableValue;
        text: TranslatableValue;
        bullets: TranslatableValue;
        link_label: TranslatableValue;
        link_url: string | null;
    }[];
};

defineProps<{ block: RenderedBlock<FeatureCardsData> }>();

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
                        gridColumns[block.data.columns] ?? gridColumns['4'],
                    )
                "
            >
                <article
                    v-for="(card, index) in block.data.cards"
                    :key="index"
                    v-reveal="index * 90"
                    class="group relative flex flex-col overflow-hidden rounded-card border border-site-border/80 bg-site-surface p-7 text-site-ink shadow-card transition duration-300 hover:-translate-y-1 hover:border-site-primary/60 hover:shadow-card-hover"
                >
                    <span
                        :class="
                            cn(
                                'absolute inset-x-0 top-0 h-1',
                                accent(card.color).bar,
                            )
                        "
                        aria-hidden="true"
                    />
                    <span
                        :class="
                            cn(
                                'flex size-14 items-center justify-center rounded-2xl transition-transform duration-300 group-hover:scale-105',
                                accent(card.color).tile,
                            )
                        "
                    >
                        <DynamicIcon :name="card.icon" class="size-7" />
                    </span>
                    <h3 class="mt-6 font-heading text-2xl font-bold tracking-wide uppercase">
                        {{ t(card.title) }}
                    </h3>
                    <p
                        v-if="t(card.text)"
                        class="mt-3 text-sm leading-relaxed text-site-muted"
                    >
                        {{ t(card.text) }}
                    </p>
                    <ul v-if="t(card.bullets)" class="mt-5 space-y-2.5 text-sm">
                        <li
                            v-for="bullet in splitLines(t(card.bullets))"
                            :key="bullet"
                            class="flex items-start gap-2.5"
                        >
                            <CircleCheck
                                :class="
                                    cn(
                                        'mt-0.5 size-4 shrink-0',
                                        accent(card.color).text,
                                    )
                                "
                            />
                            <span class="text-site-ink/85">{{ bullet }}</span>
                        </li>
                    </ul>
                    <SmartLink
                        v-if="card.link_url && t(card.link_label)"
                        :href="card.link_url"
                        :class="
                            cn(
                                'mt-auto inline-flex items-center gap-1.5 pt-6 text-sm font-semibold',
                                accent(card.color).text,
                            )
                        "
                    >
                        {{ t(card.link_label) }}
                        <ArrowRight
                            class="size-4 transition-transform group-hover:translate-x-1"
                        />
                    </SmartLink>
                </article>
            </div>
        </div>
    </SiteSection>
</template>
