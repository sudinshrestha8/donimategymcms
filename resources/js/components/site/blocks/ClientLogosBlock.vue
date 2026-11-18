<script setup lang="ts">
import { computed } from 'vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import { useTranslate } from '@/composables/useTranslate';
import type { RenderedBlock, TranslatableValue } from '@/types/cms';

type ClientLogosData = {
    eyebrow: TranslatableValue;
    title: TranslatableValue;
    subtitle: TranslatableValue;
};

type ClientLogo = {
    id: number;
    name: string;
    short_name: string | null;
    logo: string | null;
    website: string | null;
};

const props = defineProps<{
    block: RenderedBlock<ClientLogosData, { clients: ClientLogo[] }>;
}>();

const { mediaUrl } = useTranslate();

const shouldScroll = computed(() => props.block.resolved.clients.length > 5);
const track = computed(() =>
    shouldScroll.value
        ? [...props.block.resolved.clients, ...props.block.resolved.clients]
        : props.block.resolved.clients,
);
</script>

<template>
    <SiteSection
        v-if="block.resolved.clients.length"
        :settings="block.settings"
        v-slot="{ inverted }"
    >
        <div class="site-container">
            <SectionHeading
                :eyebrow="block.data.eyebrow"
                :title="block.data.title"
                :subtitle="block.data.subtitle"
                :inverted="inverted"
            />
        </div>
        <div
            class="relative mt-12 overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_10%,black_90%,transparent)]"
        >
            <ul
                :class="[
                    'flex w-max items-center gap-6 px-6',
                    shouldScroll
                        ? 'animate-marquee hover:[animation-play-state:paused]'
                        : 'mx-auto flex-wrap justify-center',
                ]"
            >
                <li
                    v-for="(client, index) in track"
                    :key="`${client.id}-${index}`"
                    :aria-hidden="
                        index >= block.resolved.clients.length
                            ? 'true'
                            : undefined
                    "
                    class="flex h-20 min-w-48 items-center justify-center gap-3 rounded-card border border-site-border/80 bg-white px-6 text-site-ink shadow-sm"
                    :title="client.name"
                >
                    <img
                        v-if="client.logo"
                        :src="mediaUrl(client.logo) ?? undefined"
                        :alt="client.name"
                        class="max-h-12 w-auto object-contain grayscale transition hover:grayscale-0"
                        loading="lazy"
                    />
                    <template v-else>
                        <span
                            class="font-heading text-lg font-bold text-site-primary"
                        >
                            {{ client.short_name || client.name }}
                        </span>
                    </template>
                </li>
            </ul>
        </div>
    </SiteSection>
</template>
