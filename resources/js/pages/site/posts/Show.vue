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

        <header
            class="hatch border-b-4 border-site-primary bg-site-dark pt-16 pb-28 text-white md:pt-20"
        >
            <div class="site-container max-w-4xl">
                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <span
                        class="bg-site-primary px-2 py-1 font-heading font-semibold tracking-[0.14em] uppercase"
                    >
                        {{ post.category }}
                    </span>
                    <span class="flex items-center gap-1.5 text-white/70">
                        <Calendar class="size-4" aria-hidden="true" />
                        <time :datetime="post.published_at">{{
                            formatDate(post.published_at)
                        }}</time>
                    </span>
                </div>
                <h1
                    class="mt-6 font-heading text-title font-extrabold text-balance uppercase"
                >
                    {{ t(post.title) }}
                </h1>
                <RichText
                    v-if="richText(post.excerpt)"
                    :text="richText(post.excerpt)"
                    formatted
                    inverted
                    class="mt-5 max-w-2xl text-lg text-white/75"
                />
            </div>
        </header>

        <div class="site-container -mt-16 max-w-4xl pb-20">
            <CoverImage
                v-if="post.cover_image"
                :src="post.cover_image"
                alt=""
                class="aspect-video rounded-card"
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
