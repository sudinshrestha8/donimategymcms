<script setup lang="ts">
import SiteEyebrow from '@/components/site/SiteEyebrow.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';
import type { TranslatableValue } from '@/types/cms';

withDefaults(
    defineProps<{
        eyebrow?: TranslatableValue;
        title?: TranslatableValue;
        subtitle?: TranslatableValue;
        align?: 'left' | 'center';
        inverted?: boolean;
    }>(),
    { align: 'left', inverted: false },
);

const { t } = useTranslate();
</script>

<template>
    <header
        v-reveal
        :class="
            cn(
                align === 'center'
                    ? 'mx-auto max-w-3xl text-center'
                    : 'grid gap-x-12 gap-y-5 lg:grid-cols-12 lg:items-end',
            )
        "
    >
        <div :class="align === 'left' && 'lg:col-span-7'">
            <SiteEyebrow
                v-if="t(eyebrow)"
                :inverted="inverted"
                :centered="align === 'center'"
            >
                {{ t(eyebrow) }}
            </SiteEyebrow>
            <h2
                v-if="t(title)"
                :class="
                    cn(
                        'font-heading text-title font-extrabold text-balance uppercase',
                        inverted ? 'text-white' : 'text-site-heading',
                    )
                "
            >
                {{ t(title) }}
            </h2>
        </div>
        <p
            v-if="t(subtitle)"
            :class="
                cn(
                    'max-w-xl text-base/relaxed text-pretty md:text-lg/relaxed',
                    inverted ? 'text-white/70' : 'text-site-muted',
                    align === 'center' ? 'mx-auto mt-5' : 'lg:col-span-5',
                )
            "
        >
            {{ t(subtitle) }}
        </p>
    </header>
</template>
