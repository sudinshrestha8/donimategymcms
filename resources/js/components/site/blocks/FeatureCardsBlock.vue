<script setup lang="ts">
import { ArrowRight, Check } from '@lucide/vue';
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
                v-reveal
                :class="
                    cn(
                        'mt-14 grid border-t border-l',
                        inverted ? 'border-white/15' : 'border-site-border',
                        gridColumns[block.data.columns] ?? gridColumns['4'],
                    )
                "
            >
                <article
                    v-for="(card, index) in block.data.cards"
                    :key="index"
                    class="card-intro"
                    :class="
                        cn(
                            'flex flex-col border-r border-b p-7 md:p-8',
                            inverted
                                ? 'border-white/15 text-white'
                                : 'border-site-border bg-site-surface text-site-ink',
                        )
                    "
                >
                    <div class="flex items-center justify-between">
                        <DynamicIcon
                            :name="card.icon"
                            :class="cn('size-8', accent(card.color).text)"
                        />
                        <span
                            :class="
                                cn(
                                    'font-heading text-sm font-semibold tracking-[0.2em] tabular-nums',
                                    inverted
                                        ? 'text-white/40'
                                        : 'text-site-muted/70',
                                )
                            "
                            aria-hidden="true"
                        >
                            {{ String(index + 1).padStart(2, '0') }}
                        </span>
                    </div>
                    <h3
                        :class="
                            cn(
                                'mt-8 font-heading text-2xl leading-tight font-bold tracking-wide uppercase',
                                inverted ? 'text-white' : 'text-site-heading',
                            )
                        "
                    >
                        {{ t(card.title) }}
                    </h3>
                    <p
                        v-if="t(card.text)"
                        :class="
                            cn(
                                'mt-3 text-sm/relaxed',
                                inverted ? 'text-white/70' : 'text-site-muted',
                            )
                        "
                    >
                        {{ t(card.text) }}
                    </p>
                    <ul v-if="t(card.bullets)" class="mt-5 space-y-2 text-sm">
                        <li
                            v-for="bullet in splitLines(t(card.bullets))"
                            :key="bullet"
                            class="flex items-start gap-2.5"
                        >
                            <Check
                                :class="
                                    cn(
                                        'mt-0.5 size-4 shrink-0',
                                        accent(card.color).text,
                                    )
                                "
                                aria-hidden="true"
                            />
                            <span>{{ bullet }}</span>
                        </li>
                    </ul>
                    <SmartLink
                        v-if="card.link_url && t(card.link_label)"
                        :href="card.link_url"
                        :class="
                            cn(
                                'group mt-auto inline-flex items-center gap-2 pt-7 font-heading text-base font-bold tracking-[0.12em] uppercase underline-offset-4 hover:underline',
                                inverted ? 'text-white' : 'text-site-heading',
                            )
                        "
                    >
                        {{ t(card.link_label) }}
                        <ArrowRight
                            class="size-4 text-site-primary transition-transform group-hover:translate-x-1 motion-reduce:transition-none"
                            aria-hidden="true"
                        />
                    </SmartLink>
                </article>
            </div>
        </div>
    </SiteSection>
</template>
