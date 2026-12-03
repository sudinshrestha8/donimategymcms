<script setup lang="ts">
import { Star } from '@lucide/vue';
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

            <div
                v-reveal
                class="mt-14 grid gap-x-10 gap-y-12 md:grid-cols-2 lg:grid-cols-3"
            >
                <figure
                    v-for="(review, index) in block.data.reviews"
                    :key="index"
                    class="card-intro"
                    :class="
                        cn(
                            'flex flex-col border-t-2 pt-6',
                            inverted
                                ? 'border-white/30'
                                : 'border-site-heading',
                        )
                    "
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="font-heading text-6xl leading-none font-extrabold text-site-primary"
                            aria-hidden="true"
                        >
                            &ldquo;
                        </span>
                        <span
                            class="flex gap-0.5 text-site-primary"
                            role="img"
                            :aria-label="`${review.rating} out of 5 stars`"
                        >
                            <Star
                                v-for="n in 5"
                                :key="n"
                                :class="
                                    cn(
                                        'size-4',
                                        n <= Number(review.rating)
                                            ? 'fill-current'
                                            : inverted
                                              ? 'text-white/25'
                                              : 'text-site-border',
                                    )
                                "
                                aria-hidden="true"
                            />
                        </span>
                    </div>
                    <blockquote
                        :class="
                            cn(
                                'mt-2 flex-1 text-lg/relaxed text-pretty',
                                inverted ? 'text-white' : 'text-site-heading',
                            )
                        "
                    >
                        {{ t(review.quote) }}
                    </blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <img
                            v-if="mediaUrl(review.photo)"
                            :src="mediaUrl(review.photo) ?? undefined"
                            alt=""
                            class="size-11 rounded-full object-cover"
                            loading="lazy"
                        />
                        <span
                            v-else
                            :class="
                                cn(
                                    'flex size-11 items-center justify-center rounded-full font-heading text-base font-bold',
                                    inverted
                                        ? 'bg-white text-site-heading'
                                        : 'bg-site-heading text-white',
                                )
                            "
                            aria-hidden="true"
                        >
                            {{ initials(review.name) }}
                        </span>
                        <span>
                            <span
                                :class="
                                    cn(
                                        'block font-heading text-lg leading-tight font-bold tracking-wide uppercase',
                                        inverted
                                            ? 'text-white'
                                            : 'text-site-heading',
                                    )
                                "
                            >
                                {{ review.name }}
                            </span>
                            <span
                                v-if="t(review.role)"
                                :class="
                                    cn(
                                        'block text-sm',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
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
