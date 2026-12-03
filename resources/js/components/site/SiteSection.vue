<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import type { BlockSettings } from '@/types/cms';

const props = defineProps<{
    settings: BlockSettings;
    class?: string;
}>();

const backgrounds: Record<string, string> = {
    white: 'bg-site-bg text-site-ink',
    soft: 'bg-site-soft text-site-ink',
    primary: 'bg-site-primary text-white',
    dark: 'bg-site-dark text-white',
};

const spacings: Record<string, string> = {
    none: '',
    sm: 'py-10 md:py-14',
    md: 'py-16 md:py-24',
    lg: 'py-20 md:py-32',
};

const inverted = computed(() =>
    ['primary', 'dark'].includes(props.settings.background ?? 'white'),
);
</script>

<template>
    <section
        :id="settings.anchor || undefined"
        :class="
            cn(
                'relative scroll-mt-24',
                backgrounds[settings.background ?? 'white'],
                spacings[settings.spacing ?? 'md'],
                settings.hide_on_mobile && 'hidden md:block',
                props.class,
            )
        "
    >
        <slot :inverted="inverted" />
    </section>
</template>
