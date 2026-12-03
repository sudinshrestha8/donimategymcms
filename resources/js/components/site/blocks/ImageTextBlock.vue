<script setup lang="ts">
import { CircleCheck } from '@lucide/vue';
import { computed } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import RichText from '@/components/site/RichText.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import { splitLines } from '@/lib/accents';
import { cn } from '@/lib/utils';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type ImageTextData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    text: TranslatableValue;
    bullets: TranslatableValue;
    cta_label: TranslatableValue;
    cta_url: string | null;
    image: string | null;
    media_side: 'left' | 'right';
    card_title: TranslatableValue;
    card_subtitle: TranslatableValue;
    facts: {
        icon: string | null;
        label: TranslatableValue;
        value: TranslatableValue;
    }[];
};

const props = defineProps<{ block: RenderedBlock<ImageTextData> }>();

const { t, mediaUrl } = useTranslate();

const image = computed(() => mediaUrl(props.block.data.image));
const hasFacts = computed(() => props.block.data.facts?.length > 0);
</script>

<template>
    <SiteSection :settings="block.settings" v-slot="{ inverted }">
        <div
            class="site-container grid items-center gap-14 lg:grid-cols-2 lg:gap-20"
        >
            <div
                v-reveal
                :class="cn(block.data.media_side === 'left' && 'lg:order-2')"
            >
                <p
                    v-if="t(block.data.eyebrow)"
                    :class="
                        cn(
                            'mb-4 inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold tracking-[0.14em] uppercase',
                            inverted
                                ? 'border border-white/15 bg-white/5 text-white'
                                : 'border border-site-primary/40 bg-site-primary/10 text-site-accent',
                        )
                    "
                >
                    <span class="size-1.5 rounded-full bg-site-accent" />
                    {{ t(block.data.eyebrow) }}
                </p>
                <h2
                    :class="
                        cn(
                            'font-heading text-4xl leading-none font-extrabold tracking-tight text-balance uppercase md:text-5xl',
                            inverted ? 'text-white' : 'text-site-heading',
                        )
                    "
                >
                    {{ t(block.data.title) }}
                </h2>
                <RichText
                    v-if="t(block.data.text)"
                    :text="t(block.data.text)"
                    :inverted="inverted"
                    :class="
                        cn(
                            'mt-6 text-base md:text-lg',
                            inverted ? 'text-white/80' : 'text-site-muted',
                        )
                    "
                />
                <ul
                    v-if="t(block.data.bullets)"
                    class="mt-7 grid gap-3 sm:grid-cols-2"
                >
                    <li
                        v-for="bullet in splitLines(t(block.data.bullets))"
                        :key="bullet"
                        class="flex items-start gap-2.5 text-sm font-medium"
                    >
                        <CircleCheck
                            class="mt-0.5 size-5 shrink-0 text-site-accent"
                        />
                        {{ bullet }}
                    </li>
                </ul>
                <SiteButton
                    v-if="block.data.cta_url && t(block.data.cta_label)"
                    :href="block.data.cta_url"
                    :variant="inverted ? 'light' : 'primary'"
                    class="mt-9"
                    arrow
                >
                    {{ t(block.data.cta_label) }}
                </SiteButton>
            </div>

            <div v-reveal="150" class="relative">
                <div
                    v-if="image"
                    class="relative overflow-hidden rounded-card shadow-card-hover"
                >
                    <img
                        :src="image"
                        :alt="t(block.data.title)"
                        class="aspect-[4/3] w-full object-cover"
                        loading="lazy"
                    />
                </div>

                <div
                    v-if="hasFacts"
                    :class="
                        cn(
                            'relative rounded-card border border-site-border bg-site-surface p-7 text-site-ink shadow-card-hover md:p-9',
                            image &&
                                'mt-6 lg:absolute lg:-bottom-10 lg:-left-10 lg:mt-0 lg:max-w-sm',
                        )
                    "
                >
                    <div
                        class="absolute -top-px right-10 left-10 h-1 rounded-b-full bg-gradient-to-r from-site-primary via-site-accent to-site-primary"
                        aria-hidden="true"
                    />
                    <p
                        v-if="t(block.data.card_title)"
                        class="font-heading text-2xl font-bold tracking-wide text-site-heading uppercase"
                    >
                        {{ t(block.data.card_title) }}
                    </p>
                    <p
                        v-if="t(block.data.card_subtitle)"
                        class="mt-1 text-sm text-site-muted"
                    >
                        {{ t(block.data.card_subtitle) }}
                    </p>
                    <dl class="mt-6 divide-y divide-site-border">
                        <div
                            v-for="(fact, index) in block.data.facts"
                            :key="index"
                            class="flex items-center gap-4 py-3.5"
                        >
                            <span
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-site-soft text-site-accent"
                            >
                                <DynamicIcon :name="fact.icon" class="size-5" />
                            </span>
                            <div class="min-w-0">
                                <dt
                                    class="text-xs font-medium tracking-wide text-site-muted uppercase"
                                >
                                    {{ t(fact.label) }}
                                </dt>
                                <dd
                                    class="font-heading font-semibold break-words"
                                >
                                    {{ t(fact.value) }}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </SiteSection>
</template>
