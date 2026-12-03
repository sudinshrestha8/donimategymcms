<script setup lang="ts">
import { Quote, Star } from '@lucide/vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type TestimonialsData = SectionHeadingData & {
    reviews:
        | {
              name: string;
              role: TranslatableValue;
              rating: string | number;
              photo: string | null;
              quote: TranslatableValue;
          }[]
        | null;
};

defineProps<{ block: RenderedBlock<TestimonialsData> }>();

const { t, mediaUrl } = useTranslate();

function initials(name: string): string {
    return name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('');
}
</script>

<template>
    <SiteSection
        v-if="block.data.reviews?.length"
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

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <figure
                    v-for="(review, index) in block.data.reviews"
                    :key="index"
                    v-reveal="index * 90"
                    class="group relative flex flex-col overflow-hidden rounded-card border border-site-border/80 bg-site-surface p-7 text-site-ink shadow-card transition duration-300 hover:-translate-y-1 hover:border-site-primary/60 hover:shadow-card-hover"
                >
                    <Quote
                        class="absolute -top-2 -right-2 size-24 rotate-12 text-site-primary/10 transition-transform duration-500 group-hover:rotate-0"
                        aria-hidden="true"
                    />
                    <div
                        class="relative flex gap-1 text-site-accent"
                        :aria-label="`${review.rating} out of 5 stars`"
                    >
                        <Star
                            v-for="n in 5"
                            :key="n"
                            :class="
                                cn(
                                    'size-5',
                                    n <= Number(review.rating)
                                        ? 'fill-current'
                                        : 'text-site-border',
                                )
                            "
                        />
                    </div>
                    <blockquote
                        class="relative mt-5 flex-1 text-base leading-relaxed text-site-ink"
                    >
                        “{{ t(review.quote) }}”
                    </blockquote>
                    <figcaption
                        class="mt-6 flex items-center gap-3 border-t border-site-border/70 pt-5"
                    >
                        <img
                            v-if="mediaUrl(review.photo)"
                            :src="mediaUrl(review.photo) ?? undefined"
                            :alt="review.name"
                            class="size-12 rounded-full object-cover ring-2 ring-site-primary/50"
                            loading="lazy"
                        />
                        <span
                            v-else
                            class="flex size-12 items-center justify-center rounded-full bg-site-primary font-heading text-lg font-bold text-white"
                        >
                            {{ initials(review.name) }}
                        </span>
                        <span>
                            <span
                                class="block font-heading text-lg font-bold tracking-wide text-site-heading uppercase"
                            >
                                {{ review.name }}
                            </span>
                            <span
                                v-if="t(review.role)"
                                class="block text-xs text-site-muted"
                            >
                                {{ t(review.role) }}
                            </span>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </SiteSection>
</template>
