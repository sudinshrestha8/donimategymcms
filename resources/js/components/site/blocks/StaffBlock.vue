<script setup lang="ts">
import CoverImage from '@/components/site/CoverImage.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type StaffData = SectionHeadingData & {
    staff_members:
        | {
              name: TranslatableValue;
              role: TranslatableValue;
              photo?: string | null;
              bio?: TranslatableValue;
          }[]
        | null;
};

defineProps<{ block: RenderedBlock<StaffData> }>();

const { t } = useTranslate();
</script>

<template>
    <SiteSection
        v-if="block.data.staff_members?.length"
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
                class="mt-14 grid gap-7 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <article
                    v-for="(member, index) in block.data.staff_members"
                    :key="index"
                    class="group overflow-hidden rounded-card border border-site-border/80 bg-site-surface text-site-ink shadow-card"
                >
                    <CoverImage
                        :src="member.photo"
                        alt=""
                        icon="users"
                        class="aspect-4/3"
                    />
                    <div class="p-6">
                        <h3 class="font-heading text-xl leading-snug font-bold tracking-wide uppercase">
                            {{ t(member.name) }}
                        </h3>
                        <p class="mt-1 text-sm font-semibold text-site-accent">
                            {{ t(member.role) }}
                        </p>
                        <p
                            v-if="t(member.bio)"
                            class="mt-3 text-sm leading-relaxed whitespace-pre-line text-site-muted"
                        >
                            {{ t(member.bio) }}
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </SiteSection>
</template>
