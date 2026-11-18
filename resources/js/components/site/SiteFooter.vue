<script setup lang="ts">
import { Mail, MapPin, Phone } from '@lucide/vue';
import { computed } from 'vue';
import DynamicIcon from '@/components/site/DynamicIcon.vue';
import SiteLogo from '@/components/site/SiteLogo.vue';
import SmartLink from '@/components/site/SmartLink.vue';
import SocialIcon from '@/components/site/SocialIcon.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';

const { site, footer, brands } = useSite();
const { t, mediaUrl } = useTranslate();

const copyright = computed(() =>
    t(footer.value.copyright).replace(
        '{year}',
        String(new Date().getFullYear()),
    ),
);
</script>

<template>
    <footer class="relative overflow-hidden bg-site-dark text-white/70">
        <div
            class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-site-primary/30 blur-3xl"
            aria-hidden="true"
        />

        <div
            v-if="footer.show_brands && brands.length"
            class="relative border-b border-white/10"
        >
            <div
                class="site-container flex flex-wrap items-center justify-center gap-x-10 gap-y-4 py-8"
            >
                <SmartLink
                    v-for="brand in brands"
                    :key="brand.id"
                    :href="brand.url || '#'"
                    class="flex items-center gap-3 rounded-xl px-3 py-2 transition hover:bg-white/5"
                >
                    <img
                        v-if="brand.logo"
                        :src="mediaUrl(brand.logo) ?? undefined"
                        :alt="t(brand.name)"
                        class="size-10 rounded-lg bg-white object-contain p-1"
                    />
                    <span
                        v-else
                        class="flex size-10 items-center justify-center rounded-lg"
                        :style="{
                            backgroundColor: brand.accent_color ?? undefined,
                        }"
                    >
                        <DynamicIcon
                            :name="brand.icon"
                            class="size-5 text-white"
                        />
                    </span>
                    <span class="font-heading text-sm font-semibold text-white">
                        {{ brand.short_name }}
                    </span>
                </SmartLink>
            </div>
        </div>

        <div
            class="site-container relative grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12"
        >
            <div class="lg:col-span-4">
                <SiteLogo light />
                <p
                    v-if="t(footer.about)"
                    class="mt-5 max-w-sm text-sm leading-relaxed"
                >
                    {{ t(footer.about) }}
                </p>
                <div v-if="site.socials?.length" class="mt-6 flex gap-2.5">
                    <a
                        v-for="social in site.socials"
                        :key="social.url"
                        :href="social.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        :aria-label="social.platform"
                        class="flex size-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-site-accent"
                    >
                        <SocialIcon
                            :platform="social.platform"
                            class="size-4"
                        />
                    </a>
                </div>
            </div>

            <div
                v-for="(column, index) in footer.columns"
                :key="index"
                class="lg:col-span-2"
            >
                <h3
                    class="font-heading text-sm font-semibold tracking-wide text-white"
                >
                    {{ t(column.title) }}
                </h3>
                <ul class="mt-5 space-y-3 text-sm">
                    <li
                        v-for="link in column.links"
                        :key="link.url ?? t(link.label)"
                    >
                        <SmartLink
                            :href="link.url || '#'"
                            class="transition hover:text-site-accent"
                        >
                            {{ t(link.label) }}
                        </SmartLink>
                    </li>
                </ul>
            </div>

            <div
                class="lg:col-span-4 lg:col-start-9 xl:col-span-3 xl:col-start-10"
            >
                <h3
                    v-if="t(footer.contact_title)"
                    class="font-heading text-sm font-semibold tracking-wide text-white"
                >
                    {{ t(footer.contact_title) }}
                </h3>
                <ul class="mt-5 space-y-4 text-sm">
                    <li
                        v-for="(address, index) in site.addresses"
                        :key="`address-${index}`"
                        class="flex gap-3"
                    >
                        <MapPin
                            class="mt-0.5 size-4 shrink-0 text-site-accent"
                        />
                        <span>
                            <span
                                v-if="t(address.label)"
                                class="block text-white"
                            >
                                {{ t(address.label) }}
                            </span>
                            {{ t(address.address) }}
                        </span>
                    </li>
                    <li v-if="site.phones?.length" class="flex gap-3">
                        <Phone
                            class="mt-0.5 size-4 shrink-0 text-site-accent"
                        />
                        <span class="flex flex-col gap-1">
                            <a
                                v-for="phone in site.phones"
                                :key="phone.number"
                                :href="`tel:${phone.number.replace(/[^\d+]/g, '')}`"
                                class="transition hover:text-white"
                            >
                                {{ phone.number }}
                            </a>
                        </span>
                    </li>
                    <li v-if="site.emails?.length" class="flex gap-3">
                        <Mail class="mt-0.5 size-4 shrink-0 text-site-accent" />
                        <span class="flex min-w-0 flex-col gap-1">
                            <a
                                v-for="email in site.emails"
                                :key="email.address"
                                :href="`mailto:${email.address}`"
                                class="break-all transition hover:text-white"
                            >
                                {{ email.address }}
                            </a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="relative border-t border-white/10">
            <div
                class="site-container flex flex-col gap-3 py-6 text-xs md:flex-row md:items-center md:justify-between"
            >
                <p>{{ copyright }}</p>
                <p v-if="t(footer.legal_text)" class="text-white/50">
                    {{ t(footer.legal_text) }}
                </p>
                <div v-if="footer.legal_links?.length" class="flex gap-5">
                    <SmartLink
                        v-for="link in footer.legal_links"
                        :key="link.url ?? t(link.label)"
                        :href="link.url || '#'"
                        class="transition hover:text-white"
                    >
                        {{ t(link.label) }}
                    </SmartLink>
                </div>
            </div>
        </div>
    </footer>
</template>
