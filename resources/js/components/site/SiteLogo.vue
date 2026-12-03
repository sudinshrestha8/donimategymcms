<script setup lang="ts">
import { computed } from 'vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        light?: boolean;
        size?: 'md' | 'lg';
        class?: string;
    }>(),
    { light: false, size: 'md' },
);

const { site } = useSite();
const { t, mediaUrl } = useTranslate();

const logo = computed(() =>
    mediaUrl(
        props.light
            ? site.value.logo_light || site.value.logo
            : site.value.logo,
    ),
);

const showName = computed(() => site.value.show_logo_name || !logo.value);
</script>

<template>
    <span :class="cn('flex items-center gap-3', props.class)">
        <img
            v-if="logo"
            :src="logo"
            :alt="t(site.company_name)"
            :class="
                cn(
                    'w-auto shrink-0 rounded-full object-contain',
                    size === 'lg' ? 'h-28' : 'h-16',
                )
            "
        />
        <span v-if="showName" class="flex flex-col leading-tight">
            <span
                :class="
                    cn(
                        'font-heading text-xl font-bold tracking-wide uppercase',
                        light ? 'text-white' : 'text-site-heading',
                    )
                "
            >
                {{ t(site.company_name) }}
            </span>
            <span
                v-if="t(site.tagline)"
                :class="
                    cn(
                        'text-[0.68rem] font-medium tracking-[0.12em] uppercase',
                        light ? 'text-white/60' : 'text-site-muted',
                    )
                "
            >
                {{ t(site.tagline) }}
            </span>
        </span>
    </span>
</template>
