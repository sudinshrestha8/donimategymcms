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
                v-reveal
                class="mt-14 grid gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <article
                    v-for="(member, index) in block.data.staff_members"
                    :key="index"
                    class="card-intro"
                    :class="inverted ? 'text-white' : 'text-site-ink'"
                >
                    <CoverImage
                        :src="member.photo"
                        alt=""
                        icon="users"
                        class="aspect-4/5 rounded-card"
                    />
                    <div class="mt-5 border-l-2 border-site-primary pl-4">
                        <h3
                            :class="[
                                'font-heading text-2xl leading-tight font-bold tracking-wide uppercase',
                                inverted ? 'text-white' : 'text-site-heading',
                            ]"
                        >
                            {{ t(member.name) }}
                        </h3>
                        <p
                            class="mt-1 font-heading text-sm font-semibold tracking-[0.14em] text-site-primary uppercase"
                        >
                            {{ t(member.role) }}
                        </p>
                        <p
                            v-if="t(member.bio)"
                            :class="[
                                'mt-3 text-sm leading-relaxed whitespace-pre-line',
                                inverted ? 'text-white/70' : 'text-site-muted',
                            ]"
                        >
                            {{ t(member.bio) }}
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </SiteSection>
</template>
