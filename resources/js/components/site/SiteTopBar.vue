<script setup lang="ts">
import { Mail, MapPin, Phone } from '@lucide/vue';
import { computed } from 'vue';
import SocialIcon from '@/components/site/SocialIcon.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { useWhatsApp } from '@/composables/useWhatsApp';

const { site } = useSite();
const { t } = useTranslate();
const { whatsappUrl } = useWhatsApp();

const primaryEmail = computed(() => site.value.emails?.[0]?.address);
const primaryPhone = computed(() => site.value.phones?.[0]?.number);
const primaryAddress = computed(() => t(site.value.addresses?.[0]?.address));
const socials = computed(() =>
    (site.value.socials ?? []).filter(
        (social) => social.platform !== 'whatsapp',
    ),
);
</script>

<template>
    <div class="bg-site-dark text-sm text-white/80">
        <div
            class="site-container flex min-h-10 items-center justify-between gap-4 py-1.5"
        >
            <div class="flex min-w-0 items-center gap-5">
                <a
                    v-if="primaryPhone"
                    :href="`tel:${primaryPhone.replace(/[^\d+]/g, '')}`"
                    class="flex items-center gap-1.5 font-semibold transition hover:text-white"
                >
                    <Phone
                        class="size-3.5 text-site-primary"
                        aria-hidden="true"
                    />
                    {{ primaryPhone }}
                </a>
                <a
                    v-if="primaryEmail"
                    :href="`mailto:${primaryEmail}`"
                    class="hidden items-center gap-1.5 truncate transition hover:text-white sm:flex"
                >
                    <Mail
                        class="size-3.5 shrink-0 text-site-primary"
                        aria-hidden="true"
                    />
                    <span class="truncate">{{ primaryEmail }}</span>
                </a>
                <span
                    v-if="primaryAddress"
                    class="hidden items-center gap-1.5 md:flex"
                >
                    <MapPin
                        class="size-3.5 text-site-primary"
                        aria-hidden="true"
                    />
                    {{ primaryAddress }}
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span
                    v-if="t(site.topbar_text)"
                    class="hidden font-heading tracking-[0.2em] text-white/70 uppercase lg:inline"
                >
                    {{ t(site.topbar_text) }}
                </span>
                <div class="flex items-center gap-2.5">
                    <a
                        v-if="whatsappUrl"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp"
                        class="transition hover:opacity-70"
                    >
                        <SocialIcon platform="whatsapp" class="size-3.5" />
                    </a>
                    <a
                        v-for="social in socials"
                        :key="social.url"
                        :href="social.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        :aria-label="social.platform"
                        class="transition hover:opacity-70"
                    >
                        <SocialIcon
                            :platform="social.platform"
                            class="size-3.5"
                        />
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>
