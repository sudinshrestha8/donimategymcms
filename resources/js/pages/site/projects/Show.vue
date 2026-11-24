<script setup lang="ts">
import { Building2, Calendar, CalendarRange, Coins, Tag } from '@lucide/vue';
import CoverImage from '@/components/site/CoverImage.vue';
import RichText from '@/components/site/RichText.vue';
import SeoHead from '@/components/site/SeoHead.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useTranslate } from '@/composables/useTranslate';
import type { TranslatableRichText } from '@/lib/richText';
import type { TranslatableValue } from '@/types/cms';

defineProps<{
    project: {
        title: TranslatableValue;
        summary: TranslatableValue;
        body: TranslatableRichText;
        category: string;
        year: number | null;
        period: string | null;
        cover_image: string | null;
        amount: string | null;
        client: { name: string; website: string | null } | null;
    };
    related: {
        id: number;
        title: TranslatableValue;
        category: string;
        year: number | null;
        cover_image: string | null;
        url: string;
    }[];
}>();

const { t, richText } = useTranslate();
</script>

<template>
    <div>
        <SeoHead
            :title="project.title"
            :description="project.summary"
            :image="project.cover_image"
        />

        <section
            class="relative overflow-hidden bg-site-dark pt-16 pb-32 text-white md:pt-20"
        >
            <div
                class="pointer-events-none absolute -top-32 -right-32 size-[28rem] rounded-full bg-site-primary/40 blur-3xl"
                aria-hidden="true"
            />
            <div class="site-container relative">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-[0.14em] uppercase"
                >
                    <span class="size-1.5 rounded-full bg-site-accent" />
                    {{ project.category }}
                </span>
                <h1
                    class="mt-5 max-w-4xl font-heading text-3xl leading-tight font-extrabold text-balance md:text-5xl"
                >
                    {{ t(project.title) }}
                </h1>
                <p
                    v-if="t(project.summary)"
                    class="mt-5 max-w-3xl text-lg text-white/80"
                >
                    {{ t(project.summary) }}
                </p>
            </div>
        </section>

        <section class="site-container relative -mt-20 pb-20">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <CoverImage
                        :src="project.cover_image"
                        :alt="t(project.title)"
                        icon="briefcase"
                        class="aspect-[16/9] rounded-card shadow-card-hover"
                    />
                    <RichText
                        v-if="richText(project.body)"
                        :text="richText(project.body)"
                        formatted
                        class="mt-10 text-lg text-site-muted"
                    />
                </div>
                <aside class="lg:col-span-4">
                    <dl
                        class="space-y-5 rounded-card border border-site-border bg-white p-7 shadow-card lg:sticky lg:top-28"
                    >
                        <div v-if="project.client" class="flex gap-4">
                            <Building2
                                class="mt-0.5 size-5 shrink-0 text-site-accent"
                            />
                            <div>
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    Client
                                </dt>
                                <dd class="font-semibold">
                                    {{ project.client.name }}
                                </dd>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <Tag
                                class="mt-0.5 size-5 shrink-0 text-site-accent"
                            />
                            <div>
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    Category
                                </dt>
                                <dd class="font-semibold">
                                    {{ project.category }}
                                </dd>
                            </div>
                        </div>
                        <div v-if="project.year" class="flex gap-4">
                            <Calendar
                                class="mt-0.5 size-5 shrink-0 text-site-accent"
                            />
                            <div>
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    Year
                                </dt>
                                <dd class="font-semibold">
                                    {{ project.year }}
                                </dd>
                            </div>
                        </div>
                        <div v-if="project.period" class="flex gap-4">
                            <CalendarRange
                                class="mt-0.5 size-5 shrink-0 text-site-accent"
                            />
                            <div>
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    Duration
                                </dt>
                                <dd class="font-semibold">
                                    {{ project.period }}
                                </dd>
                            </div>
                        </div>
                        <div v-if="project.amount" class="flex gap-4">
                            <Coins
                                class="mt-0.5 size-5 shrink-0 text-site-accent"
                            />
                            <div>
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    Contract value
                                </dt>
                                <dd class="font-semibold">
                                    NPR
                                    {{
                                        Number(project.amount).toLocaleString()
                                    }}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </aside>
            </div>

            <div v-if="related.length" class="mt-20">
                <div class="grid gap-7 md:grid-cols-3">
                    <SmartLink
                        v-for="item in related"
                        :key="item.id"
                        :href="item.url"
                        class="group overflow-hidden rounded-card border border-site-border bg-white shadow-card transition hover:-translate-y-1 hover:shadow-card-hover"
                    >
                        <CoverImage
                            :src="item.cover_image"
                            :alt="t(item.title)"
                            icon="briefcase"
                            class="aspect-[16/10]"
                        />
                        <div class="p-5">
                            <p class="text-xs font-semibold text-site-accent">
                                {{ item.category
                                }}<template v-if="item.year">
                                    · {{ item.year }}</template
                                >
                            </p>
                            <p
                                class="mt-2 line-clamp-2 font-heading font-bold group-hover:text-site-primary"
                            >
                                {{ t(item.title) }}
                            </p>
                        </div>
                    </SmartLink>
                </div>
            </div>
        </section>
    </div>
</template>
