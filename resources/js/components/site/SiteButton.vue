<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { cn } from '@/lib/utils';

type Variant = 'primary' | 'accent' | 'outline' | 'light' | 'outline-light';

withDefaults(
    defineProps<{
        href: string;
        variant?: Variant;
        size?: 'md' | 'lg';
        arrow?: boolean;
    }>(),
    { variant: 'primary', size: 'md', arrow: false },
);

const variants: Record<Variant, string> = {
    primary:
        'bg-site-primary text-white shadow-lg shadow-site-primary/25 hover:bg-site-primary-dark',
    accent: 'bg-site-accent text-white shadow-lg shadow-site-accent/30 hover:brightness-95',
    outline:
        'border border-site-primary/30 bg-white text-site-primary hover:border-site-primary hover:bg-site-primary/5',
    light: 'bg-white text-site-primary-dark shadow-lg hover:bg-site-soft',
    'outline-light':
        'border border-white/40 text-white hover:border-white hover:bg-white/10',
};
</script>

<template>
    <SmartLink
        :href="href"
        :class="
            cn(
                'group inline-flex items-center justify-center gap-2 rounded-button font-heading font-semibold transition-all duration-200 focus-visible:ring-2 focus-visible:ring-site-accent focus-visible:ring-offset-2 focus-visible:outline-none',
                size === 'lg' ? 'px-7 py-3.5 text-base' : 'px-5 py-2.5 text-sm',
                variants[variant],
            )
        "
    >
        <slot />
        <ArrowRight
            v-if="arrow"
            class="size-4 transition-transform group-hover:translate-x-0.5"
        />
    </SmartLink>
</template>
