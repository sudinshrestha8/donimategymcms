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
            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
            loading="lazy"
        />
        <div
            v-else
            class="flex h-full w-full items-center justify-center bg-linear-to-br from-site-primary-dark via-site-dark to-site-bg"
        >
            <DynamicIcon
                :name="icon || 'dumbbell'"
                class="relative size-14 text-white/30"
            />
        </div>
    </div>
</template>
