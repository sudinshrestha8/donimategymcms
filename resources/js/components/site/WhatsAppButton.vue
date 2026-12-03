<script setup lang="ts">
import { computed } from 'vue';
import SocialIcon from '@/components/site/SocialIcon.vue';
import { useSite } from '@/composables/useSite';
import { useWhatsApp } from '@/composables/useWhatsApp';

const { site } = useSite();
const { whatsappUrl } = useWhatsApp();

const visible = computed(
    () => site.value.show_whatsapp_button && whatsappUrl.value !== null,
);
</script>

<template>
    <a
        v-if="visible"
        :href="whatsappUrl ?? undefined"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat with us on WhatsApp"
        class="group fixed right-4 bottom-4 z-40 flex items-center gap-3 sm:right-6 sm:bottom-6"
    >
        <span
            class="pointer-events-none hidden rounded-full border border-white/10 bg-site-surface px-4 py-2 text-sm font-semibold text-site-heading opacity-0 shadow-card transition duration-300 group-hover:opacity-100 sm:block"
        >
            Chat on WhatsApp
        </span>
        <span class="relative flex size-14 items-center justify-center">
            <span
                class="animate-pulse-ring absolute inset-0 rounded-full bg-[#25d366]"
                aria-hidden="true"
            />
            <span
                class="relative flex size-14 items-center justify-center rounded-full bg-[#25d366] text-white shadow-lg shadow-black/50 transition-transform duration-300 group-hover:scale-110"
            >
                <SocialIcon platform="whatsapp" class="size-7" />
            </span>
        </span>
    </a>
</template>
