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
        'btn-shine bg-site-primary text-white shadow-lg shadow-site-primary/30 hover:bg-site-primary-dark hover:shadow-site-primary/50',
    accent: 'btn-shine bg-site-primary text-white shadow-lg shadow-site-primary/35 hover:-translate-y-0.5 hover:bg-site-accent hover:shadow-site-accent/40',
    outline:
        'border-2 border-white/25 bg-transparent text-site-heading hover:border-site-accent hover:bg-site-accent/10 hover:text-site-accent',
    light: 'btn-shine bg-white text-black shadow-lg hover:bg-white/90',
    'outline-light':
        'border-2 border-white/40 text-white hover:border-white hover:bg-white/10',
};
</script>

<template>
    <SmartLink
        :href="href"
        :class="
            cn(
                'group inline-flex items-center justify-center gap-2 rounded-button font-heading font-semibold tracking-wider uppercase transition-all duration-200 focus-visible:ring-2 focus-visible:ring-site-accent focus-visible:ring-offset-2 focus-visible:ring-offset-site-bg focus-visible:outline-none',
                size === 'lg'
                    ? 'px-8 py-3.5 text-lg'
                    : 'px-5 py-2.5 text-base',
                variants[variant],
            )
        "
    >
        <slot />
        <ArrowRight
            v-if="arrow"
            class="size-4 transition-transform group-hover:translate-x-1"
        />
    </SmartLink>
</template>
