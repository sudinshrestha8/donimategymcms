<script setup lang="ts">
import { Ticket } from '@lucide/vue';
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
                :class="
                    cn(
                        'mt-14 grid items-stretch gap-6',
                        gridColumns[block.data.columns] ?? gridColumns['4'],
                    )
                "
            >
                <article
                    v-for="(group, index) in block.data.groups"
                    :key="index"
                    v-reveal="index * 90"
                    :class="
                        cn(
                            'group relative flex flex-col overflow-hidden rounded-card border bg-site-surface p-7 text-site-ink shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-card-hover',
                            group.featured
                                ? 'border-site-primary bg-linear-to-b from-site-primary/20 via-site-surface to-site-surface shadow-card-hover'
                                : 'border-site-border/80 hover:border-site-primary/60',
                        )
                    "
                >
                    <span
                        :class="
                            cn(
                                'absolute inset-x-0 top-0 h-1',
                                group.featured
                                    ? 'bg-linear-to-r from-site-primary via-site-accent to-site-primary'
                                    : 'bg-site-border transition-colors duration-300 group-hover:bg-site-primary',
                            )
                        "
                        aria-hidden="true"
                    />
                    <span
                        v-if="t(group.badge)"
                        class="absolute top-4 right-4 rounded-full bg-site-primary px-3 py-1 font-heading text-xs font-bold tracking-widest text-white uppercase"
                    >
                        {{ t(group.badge) }}
                    </span>

                    <span
                        class="flex size-14 items-center justify-center rounded-2xl bg-site-primary/15 text-site-accent transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6"
                    >
                        <DynamicIcon :name="group.icon || 'dumbbell'" class="size-7" />
                    </span>
                    <h3
                        class="mt-5 font-heading text-3xl font-extrabold tracking-wide text-site-heading uppercase"
                    >
                        {{ t(group.title) }}
                    </h3>
                    <p
                        v-if="t(group.description)"
                        class="mt-2 text-sm text-site-muted"
                    >
                        {{ t(group.description) }}
                    </p>

                    <ul class="mt-6 flex-1 divide-y divide-site-border/70">
                        <li
                            v-for="(plan, planIndex) in group.plans"
                            :key="planIndex"
                            class="flex items-baseline justify-between gap-4 py-3.5"
                        >
                            <span class="text-sm font-medium text-white/80">
                                {{ t(plan.duration) }}
                            </span>
                            <span class="text-right whitespace-nowrap">
                                <span
                                    class="mr-1 text-xs font-semibold tracking-wider text-site-muted uppercase"
                                >
                                    {{ block.data.currency }}
                                </span>
                                <span
                                    class="font-heading text-3xl font-extrabold text-site-heading transition-colors group-hover:text-site-accent"
                                >
                                    {{ plan.price }}
                                </span>
                            </span>
                        </li>
                    </ul>
                </article>
            </div>

            <div
                v-if="block.data.admission_price"
                v-reveal="120"
                class="relative mt-8 flex flex-col items-start justify-between gap-6 overflow-hidden rounded-card border border-site-primary/40 bg-linear-to-r from-site-primary/20 via-site-surface to-site-surface p-7 md:flex-row md:items-center md:p-8"
            >
                <div class="flex items-center gap-5">
                    <span
                        class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-site-primary text-white"
                    >
                        <Ticket class="size-7" />
                    </span>
                    <div>
                        <p
                            class="font-heading text-2xl font-bold tracking-wide text-site-heading uppercase"
                        >
                            {{
                                t(block.data.admission_label) || 'Admission fee'
                            }}
                            <span class="ml-2 text-site-accent">
                                {{ block.data.currency }}
                                {{ block.data.admission_price }}
                            </span>
                        </p>
                        <p
                            v-if="t(block.data.footnote)"
                            class="mt-1 text-sm text-site-muted"
                        >
                            {{ t(block.data.footnote) }}
                        </p>
                    </div>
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
                class="mt-8 text-center text-sm text-site-muted"
            >
                {{ t(block.data.footnote) }}
            </p>
        </div>
    </SiteSection>
</template>
