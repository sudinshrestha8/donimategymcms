<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import SmartLink from '@/components/site/SmartLink.vue';
import { cn } from '@/lib/utils';

type Variant = 'primary' | 'accent' | 'outline' | 'light' | 'outline-light';

const props = withDefaults(
    defineProps<{
        href: string;
        variant?: Variant;
        size?: 'md' | 'lg';
        arrow?: boolean;
        class?: string;
    }>(),
    { variant: 'primary', size: 'md', arrow: false },
);

const variants: Record<Variant, string> = {
    primary:
        'bg-site-heading text-white hover:bg-site-primary focus-visible:outline-site-primary',
    accent: 'bg-site-primary text-white hover:bg-site-primary-dark focus-visible:outline-site-heading',
    outline:
        'border-2 border-site-heading text-site-heading hover:bg-site-heading hover:text-white focus-visible:outline-site-primary',
    light: 'bg-white text-site-heading hover:bg-site-heading hover:text-white focus-visible:outline-white',
    'outline-light':
        'border-2 border-white/60 text-white hover:border-white hover:bg-white hover:text-site-heading focus-visible:outline-white',
};
</script>

<template>
    <SmartLink
        :href="href"
        :class="
            cn(
                'press group inline-flex items-center justify-center gap-2.5 rounded-button text-center font-heading font-bold tracking-[0.12em] uppercase transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-3',
                size === 'lg'
                    ? 'min-h-14 px-8 py-3 text-lg'
                    : 'min-h-11 px-5 py-2 text-base',
                variants[variant],
                props.class,
            )
        "
    >
        <slot />
        <ArrowRight
            v-if="arrow"
            class="size-5 transition-transform group-hover:translate-x-1 motion-reduce:transition-none"
            aria-hidden="true"
        />
    </SmartLink>
</template>
