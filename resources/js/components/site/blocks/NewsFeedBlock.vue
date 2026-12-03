<script setup lang="ts">
import { ArrowRight, Calendar } from '@lucide/vue';
import CoverImage from '@/components/site/CoverImage.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useDateFormat } from '@/composables/useDateFormat';
import { useTranslate } from '@/composables/useTranslate';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type NewsFeedData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    read_more_label: TranslatableValue;
    cta_label: TranslatableValue;
    cta_url: string | null;
};

type PostCard = {
    id: number;
    title: TranslatableValue;
    excerpt: TranslatableValue;
    category: string;
    cover_image: string | null;
    published_at: string | null;
    url: string;
};

defineProps<{
    block: RenderedBlock<NewsFeedData, { posts: PostCard[] }>;
}>();

const { t } = useTranslate();
const { formatDate } = useDateFormat();
</script>

<template>
    <SiteSection
        v-if="block.resolved.posts.length"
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
                class="mt-14 grid gap-7 md:grid-cols-2 lg:grid-cols-3"
            >
                <SmartLink
                    v-for="post in block.resolved.posts"
                    :key="post.id"
                    class="card-intro"
                    :href="post.url"
                    :class="[
                        'group flex flex-col',
                        inverted ? 'text-white' : 'text-site-ink',
                    ]"
                >
                    <CoverImage
                        :src="post.cover_image"
                        alt=""
                        icon="newspaper"
                        class="aspect-video rounded-card"
                    />
                    <div class="flex flex-1 flex-col pt-5">
                        <div class="flex items-center gap-3 text-xs">
                            <span
                                class="bg-site-primary px-2 py-1 font-heading font-semibold tracking-[0.14em] text-white uppercase"
                            >
                                {{ post.category }}
                            </span>
                            <span
                                v-if="post.published_at"
                                class="flex items-center gap-1.5 text-site-muted"
                            >
                                <Calendar class="size-3.5" />
                                {{ formatDate(post.published_at) }}
                            </span>
                        </div>
                        <h3
                            class="mt-4 line-clamp-2 font-heading text-2xl leading-tight font-bold tracking-wide uppercase decoration-site-primary decoration-2 underline-offset-4 group-hover:underline"
                        >
                            {{ t(post.title) }}
                        </h3>
                        <p
                            v-if="t(post.excerpt)"
                            class="mt-3 line-clamp-3 text-sm leading-relaxed text-site-muted"
                        >
                            {{ t(post.excerpt) }}
                        </p>
                        <span
                            v-if="t(block.data.read_more_label)"
                            class="mt-auto inline-flex items-center gap-2 pt-5 font-heading text-sm font-bold tracking-[0.14em] uppercase"
                            aria-hidden="true"
                        >
                            {{ t(block.data.read_more_label) }}
                            <ArrowRight
                                class="size-4 text-site-primary transition-transform group-hover:translate-x-1 motion-reduce:transition-none"
                            />
                        </span>
                    </div>
                </SmartLink>
            </div>

            <div
                v-if="block.data.cta_url && t(block.data.cta_label)"
                class="mt-12 flex justify-center"
            >
                <SiteButton
                    :href="block.data.cta_url"
                    :variant="inverted ? 'light' : 'outline'"
                    arrow
                >
                    {{ t(block.data.cta_label) }}
                </SiteButton>
            </div>
        </div>
    </SiteSection>
</template>
