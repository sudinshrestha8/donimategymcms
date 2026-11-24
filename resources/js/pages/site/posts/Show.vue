<script setup lang="ts">
import { Calendar } from '@lucide/vue';
import CoverImage from '@/components/site/CoverImage.vue';
import RichText from '@/components/site/RichText.vue';
import SeoHead from '@/components/site/SeoHead.vue';
import { useDateFormat } from '@/composables/useDateFormat';
import { useTranslate } from '@/composables/useTranslate';
import type { TranslatableRichText } from '@/lib/richText';
import type { TranslatableValue } from '@/types/cms';

defineProps<{
    post: {
        title: TranslatableValue;
        excerpt: TranslatableRichText;
        excerpt_summary: TranslatableValue;
        body: TranslatableRichText;
        category: string;
        cover_image: string | null;
        published_at: string;
    };
}>();

const { t, richText } = useTranslate();
const { formatDate } = useDateFormat();
</script>

<template>
    <article>
        <SeoHead
            :title="post.title"
            :description="post.excerpt_summary"
            :image="post.cover_image"
        />

        <header class="bg-site-soft pt-16 pb-28 md:pt-20">
            <div class="site-container max-w-4xl text-center">
                <div class="flex items-center justify-center gap-3 text-sm">
                    <span
                        class="rounded-full bg-site-accent/10 px-3 py-1 font-semibold text-site-accent"
                    >
                        {{ post.category }}
                    </span>
                    <span class="flex items-center gap-1.5 text-site-muted">
                        <Calendar class="size-4" />
                        <time :datetime="post.published_at">{{
                            formatDate(post.published_at)
                        }}</time>
                    </span>
                </div>
                <h1
                    class="mt-6 font-heading text-3xl leading-tight font-extrabold text-balance text-site-primary-dark md:text-5xl"
                >
                    {{ t(post.title) }}
                </h1>
                <RichText
                    v-if="richText(post.excerpt)"
                    :text="richText(post.excerpt)"
                    formatted
                    class="mx-auto mt-5 max-w-2xl text-lg text-site-muted"
                />
            </div>
        </header>

        <div class="site-container -mt-16 max-w-4xl pb-20">
            <CoverImage
                v-if="post.cover_image"
                :src="post.cover_image"
                :alt="t(post.title)"
                class="aspect-[16/9] rounded-card shadow-card-hover"
            />
            <RichText
                v-if="richText(post.body)"
                :text="richText(post.body)"
                formatted
                class="mt-12 text-lg text-site-ink/85"
            />
        </div>
    </article>
</template>
