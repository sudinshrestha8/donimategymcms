<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    href: string;
}>();

const isExternal = computed(() => /^(https?:)?\/\//.test(props.href));
const isPlain = computed(
    () =>
        isExternal.value ||
        /^(mailto:|tel:|#)/.test(props.href) ||
        props.href.includes('#'),
);
</script>

<template>
    <a
        v-if="isPlain"
        :href="href"
        :target="isExternal ? '_blank' : undefined"
        :rel="isExternal ? 'noopener noreferrer' : undefined"
    >
        <slot />
    </a>
    <Link v-else :href="href">
        <slot />
    </Link>
</template>
