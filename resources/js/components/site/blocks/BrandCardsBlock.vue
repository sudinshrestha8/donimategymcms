<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type {
    BrandSummary,
    RenderedBlock,
    TranslatableValue,
} from '@/types/cms';

type BrandCardsData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    link_label: TranslatableValue;
};

defineProps<{
    block: RenderedBlock<BrandCardsData, { brands: BrandSummary[] }>;
}>();

const { t, mediaUrl } = useTranslate();
</script>

<template>
    <SiteSection
        v-if="block.resolved.brands.length"
        :settings="block.settings"
        v-slot="{ inverted }"
    >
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
                        'mt-14 grid gap-7 md:grid-cols-2',
                        block.resolved.brands.length >= 3 && 'lg:grid-cols-3',
                    )
                "
            >
                <component
                    :is="brand.url ? SmartLink : 'article'"
                    v-for="(brand, index) in block.resolved.brands"
                    :key="brand.id"
                    v-reveal="index * 100"
                    :href="brand.url ?? undefined"
                    class="group relative flex flex-col overflow-hidden rounded-card border border-site-border/80 bg-white p-8 text-site-ink shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover"
                    :style="{
                        '--brand': brand.accent_color || 'var(--site-primary)',
                    }"
                >
                    <span
                        class="absolute inset-x-0 top-0 h-1.5 bg-[var(--brand)]"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -top-16 -right-16 size-40 rounded-full bg-[var(--brand)] opacity-[0.07] transition-transform duration-500 group-hover:scale-125"
                        aria-hidden="true"
                    />
                    <div class="flex items-center gap-4">
                        <img
                            v-if="brand.logo"
                            :src="mediaUrl(brand.logo) ?? undefined"
                            :alt="t(brand.name)"
                            class="size-16 rounded-2xl border border-site-border bg-white object-contain p-1.5"
                            loading="lazy"
                        />
                        <span
                            v-else
                            class="flex size-16 items-center justify-center rounded-2xl bg-[var(--brand)] text-white"
                        >
                            <DynamicIcon :name="brand.icon" class="size-8" />
                        </span>
                        <span
                            class="rounded-full bg-[var(--brand)]/10 px-3 py-1 font-heading text-xs font-bold tracking-wider text-[var(--brand)]"
                        >
                            {{ brand.short_name }}
                        </span>
                    </div>
                    <h3 class="mt-6 font-heading text-xl font-bold">
                        {{ t(brand.name) }}
                    </h3>
                    <p
                        v-if="t(brand.tagline)"
                        class="mt-1.5 text-sm font-semibold text-[var(--brand)]"
                    >
                        {{ t(brand.tagline) }}
                    </p>
                    <p
                        v-if="t(brand.description)"
                        class="mt-4 text-sm leading-relaxed text-site-muted"
                    >
                        {{ t(brand.description) }}
                    </p>
                    <span
                        v-if="brand.url && t(block.data.link_label)"
                        class="mt-auto inline-flex items-center gap-1.5 pt-6 text-sm font-semibold text-[var(--brand)]"
                    >
                        {{ t(block.data.link_label) }}
                        <ArrowUpRight
                            class="size-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                        />
                    </span>
                </component>
            </div>
        </div>
    </SiteSection>
</template>
