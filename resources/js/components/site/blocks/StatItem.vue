<script setup lang="ts">
import { ref } from 'vue';
import { useCountUp } from '@/composables/useCountUp';

const props = defineProps<{
    value: number;
    suffix?: string | null;
    label: string;
    description?: string;
}>();

const element = ref<HTMLElement | null>(null);
const display = useCountUp(() => Number(props.value) || 0, element);
</script>

<template>
    <div ref="element" class="px-4 text-center">
        <p
            class="font-heading text-4xl font-extrabold tracking-tight text-white md:text-5xl"
        >
            {{ display.toLocaleString()
            }}<span class="text-site-accent">{{ suffix }}</span>
        </p>
        <p
            class="mt-2 font-heading text-sm font-semibold tracking-wide text-white uppercase"
        >
            {{ label }}
        </p>
        <p v-if="description" class="mt-1 text-xs text-white/65">
            {{ description }}
        </p>
    </div>
</template>
