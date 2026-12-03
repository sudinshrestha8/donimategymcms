<script setup lang="ts">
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
    { align: 'center', inverted: false },
);

const { t } = useTranslate();
</script>

<template>
    <header
        v-reveal
        :class="
            cn(
                'max-w-3xl',
                align === 'center' ? 'mx-auto text-center' : 'text-left',
            )
        "
    >
        <p
            v-if="t(eyebrow)"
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
            {{ t(eyebrow) }}
        </p>
        <h2
            v-if="t(title)"
            :class="
                cn(
                    'font-heading text-4xl leading-none font-extrabold tracking-tight text-balance uppercase md:text-5xl lg:text-6xl',
                    inverted ? 'text-white' : 'text-site-heading',
                )
            "
        >
            {{ t(title) }}
        </h2>
        <span
            v-if="t(title)"
            :class="cn('mt-5 block h-1 w-16 rounded-full bg-site-primary', align === 'center' && 'mx-auto')"
            aria-hidden="true"
        />
        <p
            v-if="t(subtitle)"
            :class="
                cn(
                    'mt-4 text-base leading-relaxed text-pretty md:text-lg',
                    inverted ? 'text-white/75' : 'text-site-muted',
                )
            "
        >
            {{ t(subtitle) }}
        </p>
    </header>
</template>
