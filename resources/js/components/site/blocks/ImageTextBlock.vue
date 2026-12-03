<script setup lang="ts">
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import RichText from '@/components/site/RichText.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteEyebrow from '@/components/site/SiteEyebrow.vue';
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
const mediaLeft = computed(() => props.block.data.media_side === 'left');
</script>

<template>
    <SiteSection :settings="block.settings" v-slot="{ inverted }">
        <div
            class="site-container grid items-center gap-14 lg:grid-cols-12 lg:gap-16"
        >
            <div
                v-reveal
                :class="
                    cn(
                        'lg:col-span-6',
                        mediaLeft && 'lg:order-2 lg:col-start-7',
                    )
                "
            >
                <SiteEyebrow v-if="t(block.data.eyebrow)" :inverted="inverted">
                    {{ t(block.data.eyebrow) }}
                </SiteEyebrow>
                <h2
                    :class="
                        cn(
                            'font-heading text-title font-extrabold text-balance uppercase',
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
                            'mt-6 max-w-prose text-base md:text-lg',
                            inverted ? 'text-white/80' : 'text-site-muted',
                        )
                    "
                />
                <ul
                    v-if="t(block.data.bullets)"
                    :class="
                        cn(
                            'mt-8 grid border-t sm:grid-cols-2 sm:gap-x-8',
                            inverted ? 'border-white/15' : 'border-site-border',
                        )
                    "
                >
                    <li
                        v-for="bullet in splitLines(t(block.data.bullets))"
                        :key="bullet"
                        :class="
                            cn(
                                'flex items-start gap-3 border-b py-3 text-sm font-medium',
                                inverted
                                    ? 'border-white/15'
                                    : 'border-site-border',
                            )
                        "
                    >
                        <Check
                            class="mt-0.5 size-4 shrink-0 text-site-primary"
                            aria-hidden="true"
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

            <div
                v-reveal
                :class="
                    cn(
                        'relative lg:col-span-6',
                        mediaLeft ? 'lg:order-1' : 'lg:col-start-7',
                    )
                "
            >
                <div v-if="image" class="relative">
                    <div
                        :class="
                            cn(
                                'absolute inset-0 translate-y-4 rounded-card bg-site-primary',
                                mediaLeft ? '-translate-x-4' : 'translate-x-4',
                            )
                        "
                        aria-hidden="true"
                    />
                    <img
                        :src="image"
                        :alt="t(block.data.title)"
                        class="relative aspect-4/3 w-full rounded-card object-cover"
                        loading="lazy"
                    />
                </div>

                <div
                    v-if="hasFacts"
                    :class="
                        cn(
                            'relative rounded-card border border-site-border bg-site-surface p-7 text-site-ink md:p-8',
                            image &&
                                'mt-10 lg:absolute lg:-bottom-12 lg:mt-0 lg:max-w-sm',
                            image && (mediaLeft ? 'lg:-right-8' : 'lg:-left-8'),
                            image && 'shadow-card-hover',
                        )
                    "
                >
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
                    <dl class="mt-5 divide-y divide-site-border">
                        <div
                            v-for="(fact, index) in block.data.facts"
                            :key="index"
                            class="flex items-center gap-4 py-3.5"
                        >
                            <DynamicIcon
                                :name="fact.icon"
                                class="size-5 shrink-0 text-site-primary"
                            />
                            <div class="min-w-0">
                                <dt
                                    class="text-xs tracking-[0.14em] text-site-muted uppercase"
                                >
                                    {{ t(fact.label) }}
                                </dt>
                                <dd
                                    class="font-heading text-lg font-semibold break-words text-site-heading"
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
