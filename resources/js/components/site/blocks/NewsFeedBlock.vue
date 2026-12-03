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

            <div class="mt-14 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                <SmartLink
                    v-for="(post, index) in block.resolved.posts"
                    :key="post.id"
                    v-reveal="index * 100"
                    :href="post.url"
                    class="group flex flex-col overflow-hidden rounded-card border border-site-border/80 bg-site-surface text-site-ink shadow-card transition duration-300 hover:-translate-y-1 hover:border-site-primary/60 hover:shadow-card-hover"
                >
                    <CoverImage
                        :src="post.cover_image"
                        :alt="t(post.title)"
                        icon="newspaper"
                        class="aspect-[16/9]"
                    />
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center gap-3 text-xs">
                            <span
                                class="rounded-full bg-site-primary/15 px-2.5 py-1 font-semibold text-site-accent"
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
                            class="mt-4 line-clamp-2 font-heading text-xl leading-snug font-bold tracking-wide uppercase transition-colors group-hover:text-site-accent"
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
                            class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-site-accent"
                        >
                            {{ t(block.data.read_more_label) }}
                            <ArrowRight
                                class="size-4 transition-transform group-hover:translate-x-1"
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
