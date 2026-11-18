<script setup lang="ts">
import { Mail, MapPin, Phone } from '@lucide/vue';
import { computed } from 'vue';
import SocialIcon from '@/components/site/SocialIcon.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';

const { site } = useSite();
const { t } = useTranslate();

const primaryEmail = computed(() => site.value.emails?.[0]?.address);
const primaryPhone = computed(() => site.value.phones?.[0]?.number);
const primaryAddress = computed(() => t(site.value.addresses?.[0]?.address));
</script>

<template>
    <div class="bg-site-dark text-xs text-white/80">
        <div
            class="site-container flex h-10 items-center justify-between gap-4"
        >
            <div class="flex min-w-0 items-center gap-5">
                <a
                    v-if="primaryEmail"
                    :href="`mailto:${primaryEmail}`"
                    class="flex items-center gap-1.5 truncate transition hover:text-white"
                >
                    <Mail class="size-3.5 shrink-0 text-site-accent" />
                    <span class="truncate">{{ primaryEmail }}</span>
                </a>
                <a
                    v-if="primaryPhone"
                    :href="`tel:${primaryPhone.replace(/[^\d+]/g, '')}`"
                    class="hidden items-center gap-1.5 transition hover:text-white sm:flex"
                >
                    <Phone class="size-3.5 text-site-accent" />
                    {{ primaryPhone }}
                </a>
                <span
                    v-if="primaryAddress"
                    class="hidden items-center gap-1.5 md:flex"
                >
                    <MapPin class="size-3.5 text-site-accent" />
                    {{ primaryAddress }}
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span v-if="t(site.topbar_text)" class="hidden lg:inline">
                    {{ t(site.topbar_text) }}
                </span>
                <div class="flex items-center gap-2.5">
                    <a
                        v-for="social in site.socials"
                        :key="social.url"
                        :href="social.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        :aria-label="social.platform"
                        class="transition hover:text-site-accent"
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
