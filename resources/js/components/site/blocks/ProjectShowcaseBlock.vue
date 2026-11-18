<script setup lang="ts">
import { ArrowRight, Building2, Calendar } from '@lucide/vue';
import CoverImage from '@/components/site/CoverImage.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { useTranslate } from '@/composables/useTranslate';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type ProjectShowcaseData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
    card_link_label: TranslatableValue;
    cta_label: TranslatableValue;
    cta_url: string | null;
};

type ProjectCard = {
    id: number;
    title: TranslatableValue;
    summary: TranslatableValue;
    category: string;
    year: number | null;
    client: string | null;
    cover_image: string | null;
    url: string;
};

defineProps<{
    block: RenderedBlock<ProjectShowcaseData, { projects: ProjectCard[] }>;
}>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection
        v-if="block.resolved.projects.length"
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
                    v-for="(project, index) in block.resolved.projects"
                    :key="project.id"
                    v-reveal="index * 100"
                    :href="project.url"
                    class="group flex flex-col overflow-hidden rounded-card border border-site-border/80 bg-white text-site-ink shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover"
                >
                    <div class="relative">
                        <CoverImage
                            :src="project.cover_image"
                            :alt="t(project.title)"
                            icon="briefcase"
                            class="aspect-[16/10]"
                        />
                        <span
                            class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-site-primary shadow-sm"
                        >
                            {{ project.category }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <div
                            class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-site-muted"
                        >
                            <span
                                v-if="project.year"
                                class="flex items-center gap-1.5"
                            >
                                <Calendar class="size-3.5" />
                                {{ project.year }}
                            </span>
                            <span
                                v-if="project.client"
                                class="flex min-w-0 items-center gap-1.5"
                            >
                                <Building2 class="size-3.5 shrink-0" />
                                <span class="line-clamp-1">{{
                                    project.client
                                }}</span>
                            </span>
                        </div>
                        <h3
                            class="mt-3 line-clamp-2 font-heading text-lg leading-snug font-bold transition-colors group-hover:text-site-primary"
                        >
                            {{ t(project.title) }}
                        </h3>
                        <p
                            v-if="t(project.summary)"
                            class="mt-3 line-clamp-3 text-sm leading-relaxed text-site-muted"
                        >
                            {{ t(project.summary) }}
                        </p>
                        <span
                            v-if="t(block.data.card_link_label)"
                            class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-site-accent"
                        >
                            {{ t(block.data.card_link_label) }}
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
