<script setup lang="ts">
import { computed } from 'vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        light?: boolean;
        class?: string;
    }>(),
    { light: false },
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
</script>

<template>
    <span :class="cn('flex items-center gap-3', props.class)">
        <img
            v-if="logo"
            :src="logo"
            :alt="t(site.company_name)"
            :class="
                cn(
                    'h-12 w-auto object-contain',
                    light && !site.logo_light && 'rounded-lg bg-white p-1',
                )
            "
        />
        <span class="flex flex-col leading-tight">
            <span
                :class="
                    cn(
                        'font-heading text-[0.95rem] font-bold tracking-tight',
                        light ? 'text-white' : 'text-site-primary-dark',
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
