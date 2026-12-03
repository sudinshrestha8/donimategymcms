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
        class="press fixed right-4 bottom-4 z-40 flex size-14 items-center justify-center rounded-full bg-[#1fa855] text-white shadow-[0_8px_24px_-8px_rgb(0_0_0/0.45)] transition-colors hover:bg-[#178a45] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-site-heading sm:right-6 sm:bottom-6"
    >
        <SocialIcon platform="whatsapp" class="size-7" />
        <span class="sr-only">Chat with us on WhatsApp</span>
    </a>
</template>
