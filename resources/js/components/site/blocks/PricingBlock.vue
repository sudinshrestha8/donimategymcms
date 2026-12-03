<script setup lang="ts">
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { gridColumns } from '@/lib/accents';
import { cn } from '@/lib/utils';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type PricingData = SectionHeadingData & {
    currency: string;
    columns: string;
    groups: {
        title: TranslatableValue;
        icon: string | null;
        description: TranslatableValue;
        badge: TranslatableValue;
        featured: boolean;
        plans: { duration: TranslatableValue; price: string }[];
    }[];
    admission_label: TranslatableValue;
    admission_price: string | null;
    footnote: TranslatableValue;
    cta_label: TranslatableValue;
    cta_url: string | null;
};

defineProps<{ block: RenderedBlock<PricingData> }>();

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
                        'mt-14 grid items-stretch gap-5',
                        gridColumns[block.data.columns] ?? gridColumns['4'],
                    )
                "
            >
                <article
                    v-for="(group, index) in block.data.groups"
                    :key="index"
                    class="card-intro"
                    :class="
                        cn(
                            'relative flex flex-col rounded-card border p-7',
                            group.featured
                                ? 'hatch border-site-dark bg-site-dark text-white'
                                : 'border-site-border bg-site-surface text-site-ink',
                        )
                    "
                >
                    <div class="flex items-start justify-between gap-3">
                        <DynamicIcon
                            :name="group.icon || 'dumbbell'"
                            class="size-7 text-site-primary"
                        />
                        <span
                            v-if="t(group.badge)"
                            class="bg-site-primary px-2.5 py-1 font-heading text-xs font-bold tracking-[0.18em] text-white uppercase"
                        >
                            {{ t(group.badge) }}
                        </span>
                    </div>
                    <h3
                        :class="
                            cn(
                                'mt-6 font-heading text-3xl leading-none font-extrabold uppercase',
                                group.featured
                                    ? 'text-white'
                                    : 'text-site-heading',
                            )
                        "
                    >
                        {{ t(group.title) }}
                    </h3>
                    <p
                        v-if="t(group.description)"
                        :class="
                            cn(
                                'mt-2 text-sm',
                                group.featured
                                    ? 'text-white/70'
                                    : 'text-site-muted',
                            )
                        "
                    >
                        {{ t(group.description) }}
                    </p>

                    <dl
                        :class="
                            cn(
                                'mt-6 flex-1 divide-y border-t',
                                group.featured
                                    ? 'divide-white/15 border-white/15'
                                    : 'divide-site-border border-site-border',
                            )
                        "
                    >
                        <div
                            v-for="(plan, planIndex) in group.plans"
                            :key="planIndex"
                            class="flex items-baseline justify-between gap-4 py-3.5"
                        >
                            <dt
                                :class="
                                    cn(
                                        'text-sm',
                                        group.featured
                                            ? 'text-white/80'
                                            : 'text-site-ink',
                                    )
                                "
                            >
                                {{ t(plan.duration) }}
                            </dt>
                            <dd class="text-right whitespace-nowrap">
                                <span
                                    :class="
                                        cn(
                                            'mr-1 text-xs font-semibold tracking-wider uppercase',
                                            group.featured
                                                ? 'text-white/60'
                                                : 'text-site-muted',
                                        )
                                    "
                                >
                                    {{ block.data.currency }}
                                </span>
                                <span
                                    :class="
                                        cn(
                                            'font-heading text-3xl font-extrabold tabular-nums',
                                            group.featured
                                                ? 'text-white'
                                                : 'text-site-heading',
                                        )
                                    "
                                >
                                    {{ plan.price }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </article>
            </div>

            <div
                v-if="block.data.admission_price"
                v-reveal
                :class="
                    cn(
                        'mt-8 flex flex-col items-start justify-between gap-6 border-y-2 py-7 md:flex-row md:items-center',
                        inverted ? 'border-white/30' : 'border-site-heading',
                    )
                "
            >
                <div>
                    <p
                        :class="
                            cn(
                                'font-heading text-2xl font-bold tracking-wide uppercase',
                                inverted ? 'text-white' : 'text-site-heading',
                            )
                        "
                    >
                        {{ t(block.data.admission_label) || 'Admission fee' }}
                        <span class="ml-2 text-site-primary tabular-nums">
                            {{ block.data.currency }}
                            {{ block.data.admission_price }}
                        </span>
                    </p>
                    <p
                        v-if="t(block.data.footnote)"
                        :class="
                            cn(
                                'mt-1 max-w-2xl text-sm',
                                inverted ? 'text-white/70' : 'text-site-muted',
                            )
                        "
                    >
                        {{ t(block.data.footnote) }}
                    </p>
                </div>
                <SiteButton
                    v-if="block.data.cta_url && t(block.data.cta_label)"
                    :href="block.data.cta_url"
                    variant="accent"
                    size="lg"
                    arrow
                >
                    {{ t(block.data.cta_label) }}
                </SiteButton>
            </div>
            <p
                v-else-if="t(block.data.footnote)"
                class="mt-8 text-sm text-site-muted"
            >
                {{ t(block.data.footnote) }}
            </p>
        </div>
    </SiteSection>
</template>
