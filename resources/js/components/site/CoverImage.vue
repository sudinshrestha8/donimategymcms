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
            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
        />
        <div
            v-else
            class="flex h-full w-full items-center justify-center bg-gradient-to-br from-site-primary to-site-primary-dark"
        >
            <svg
                class="absolute inset-x-0 bottom-0 h-1/2 w-full text-white/10"
                viewBox="0 0 400 100"
                preserveAspectRatio="none"
                aria-hidden="true"
            >
                <path
                    fill="currentColor"
                    d="M0 100V60l60-30 50 25 70-45 60 40 50-20 50 30 60-25v65Z"
                />
            </svg>
            <DynamicIcon :name="icon" class="relative size-12 text-white/80" />
        </div>
    </div>
</template>
