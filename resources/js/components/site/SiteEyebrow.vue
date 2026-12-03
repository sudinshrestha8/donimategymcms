<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(defineProps<{ inverted?: boolean; centered?: boolean }>(), {
    inverted: false,
    centered: false,
});
</script>

<template>
    <p
        :class="
            cn(
                'mb-5 flex items-center gap-3 font-heading text-sm font-semibold tracking-[0.22em] uppercase',
                inverted ? 'text-white/70' : 'text-site-muted',
                centered && 'justify-center',
            )
        "
    >
        <span class="h-0.5 w-8 shrink-0 bg-site-primary" aria-hidden="true" />
        <slot />
    </p>
</template>
