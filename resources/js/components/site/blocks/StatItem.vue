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
    <div ref="element" class="border-l-2 border-white/15 pl-5">
        <p
            class="font-heading text-stat font-extrabold text-white tabular-nums"
        >
            {{ display.toLocaleString()
            }}<span class="text-site-primary">{{ suffix }}</span>
        </p>
        <p
            class="mt-3 font-heading text-base font-semibold tracking-[0.14em] text-white uppercase"
        >
            {{ label }}
        </p>
        <p v-if="description" class="mt-1 text-sm text-white/60">
            {{ description }}
        </p>
    </div>
</template>
