<script setup lang="ts">
import { computed } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';

const props = defineProps<{
    src: string | null | undefined;
    alt: string;
    icon?: string;
    class?: string;
}>();

const { mediaUrl } = useTranslate();
const url = computed(() => mediaUrl(props.src));
</script>

<template>
    <div :class="cn('relative overflow-hidden bg-site-soft', props.class)">
        <img
            v-if="url"
            :src="url"
            :alt="alt"
            class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-[1.03]"
            loading="lazy"
        />
        <div
            v-else
            class="hatch flex h-full w-full items-center justify-center bg-site-dark"
        >
            <DynamicIcon
                :name="icon || 'dumbbell'"
                class="relative size-14 text-white/30"
            />
        </div>
    </div>
</template>
