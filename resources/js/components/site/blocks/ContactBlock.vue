<script setup lang="ts">
import { Clock, Mail, MapPin, Navigation, Phone } from '@lucide/vue';
import { computed } from 'vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteButton from '@/components/site/SiteButton.vue';
import SiteSection from '@/components/site/SiteSection.vue';
import SocialIcon from '@/components/site/SocialIcon.vue';
import { useSite } from '@/composables/useSite';
import { useTranslate } from '@/composables/useTranslate';
import { useWhatsApp } from '@/composables/useWhatsApp';
import { cn } from '@/lib/utils';
import type {
    RenderedBlock,
    SectionHeadingData,
    TranslatableValue,
} from '@/types/cms';

type ContactData = SectionHeadingData & {
    show_map: boolean;
    map_query: string | null;
    whatsapp_label: TranslatableValue;
    call_label: TranslatableValue;
};

const props = defineProps<{ block: RenderedBlock<ContactData> }>();

const { site } = useSite();
const { t } = useTranslate();
const { whatsappUrl } = useWhatsApp();

const instagram = computed(() =>
    site.value.socials?.find((social) => social.platform === 'instagram'),
);
const facebook = computed(() =>
    site.value.socials?.find((social) => social.platform === 'facebook'),
);
const address = computed(() => t(site.value.addresses?.[0]?.address));
const primaryPhone = computed(() => site.value.phones?.[0]?.number);

const mapSrc = computed(() => {
    const query =
        props.block.data.map_query?.trim() ||
        address.value ||
        t(site.value.company_name);

    return `https://maps.google.com/maps?q=${encodeURIComponent(query)}&z=15&output=embed`;
});

const instagramHandle = computed(() => {
    const url = instagram.value?.url ?? '';
    const match = url.match(/instagram\.com\/([^/?#]+)/i);

    return match ? `@${match[1]}` : 'Instagram';
});
</script>

<template>
    <SiteSection :settings="block.settings" v-slot="{ inverted }">
        <div class="site-container">
            <SectionHeading
                :eyebrow="block.data.eyebrow"
                :title="block.data.title"
                :subtitle="block.data.subtitle"
                :inverted="inverted"
            />

            <div
                :class="
                    cn(
                        'mt-14 grid gap-8',
                        block.data.show_map && 'lg:grid-cols-12',
                    )
                "
            >
                <div
                    :class="
                        cn(
                            'grid content-start gap-4',
                            block.data.show_map
                                ? 'lg:col-span-5'
                                : 'sm:grid-cols-2 lg:grid-cols-3',
                        )
                    "
                >
                    <div
                        v-if="site.phones?.length"
                        v-reveal
                        class="group flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5 transition duration-300 hover:border-site-primary/60"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <Phone class="size-6" />
                        </span>
                        <div class="min-w-0">
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                {{ t(block.data.call_label) || 'Call us' }}
                            </p>
                            <a
                                v-for="phone in site.phones"
                                :key="phone.number"
                                :href="`tel:${phone.number.replace(/[^\d+]/g, '')}`"
                                class="block text-lg font-semibold text-white/85 transition hover:text-site-accent"
                            >
                                {{ phone.number }}
                            </a>
                        </div>
                    </div>

                    <a
                        v-if="whatsappUrl"
                        v-reveal="60"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5 transition duration-300 hover:border-[#25d366]/70"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-[#25d366]/15 text-[#25d366]"
                        >
                            <SocialIcon platform="whatsapp" class="size-6" />
                        </span>
                        <div>
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                {{
                                    t(block.data.whatsapp_label) ||
                                    'Chat on WhatsApp'
                                }}
                            </p>
                            <p class="text-sm text-site-muted">
                                Message us for plans, timings and offers.
                            </p>
                        </div>
                    </a>

                    <a
                        v-if="instagram"
                        v-reveal="120"
                        :href="instagram.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5 transition duration-300 hover:border-site-accent/70"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <SocialIcon platform="instagram" class="size-6" />
                        </span>
                        <div>
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                Follow on Instagram
                            </p>
                            <p class="text-sm text-site-muted">
                                {{ instagramHandle }}
                            </p>
                        </div>
                    </a>

                    <a
                        v-if="facebook"
                        v-reveal="150"
                        :href="facebook.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5 transition duration-300 hover:border-site-accent/70"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <SocialIcon platform="facebook" class="size-6" />
                        </span>
                        <p
                            class="self-center font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                        >
                            Follow on Facebook
                        </p>
                    </a>

                    <div
                        v-if="site.addresses?.length"
                        v-reveal="180"
                        class="flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <MapPin class="size-6" />
                        </span>
                        <div>
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                Visit us
                            </p>
                            <p
                                v-for="(item, index) in site.addresses"
                                :key="index"
                                class="text-white/85"
                            >
                                {{ t(item.address) }}
                            </p>
                        </div>
                    </div>

                    <div
                        v-if="site.emails?.length"
                        v-reveal="210"
                        class="flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <Mail class="size-6" />
                        </span>
                        <div class="min-w-0">
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                Email
                            </p>
                            <a
                                v-for="email in site.emails"
                                :key="email.address"
                                :href="`mailto:${email.address}`"
                                class="block break-all text-white/85 transition hover:text-site-accent"
                            >
                                {{ email.address }}
                            </a>
                        </div>
                    </div>

                    <div
                        v-if="t(site.working_hours)"
                        v-reveal="240"
                        class="flex gap-4 rounded-card border border-site-border/80 bg-site-surface p-5"
                    >
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-site-primary/15 text-site-accent"
                        >
                            <Clock class="size-6" />
                        </span>
                        <div>
                            <p
                                class="font-heading text-xl font-bold tracking-wide text-site-heading uppercase"
                            >
                                Opening hours
                            </p>
                            <p class="whitespace-pre-line text-white/85">
                                {{ t(site.working_hours) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <SiteButton
                            v-if="primaryPhone"
                            :href="`tel:${primaryPhone.replace(/[^\d+]/g, '')}`"
                            variant="accent"
                        >
                            <Phone class="size-4" />
                            {{ primaryPhone }}
                        </SiteButton>
                        <SiteButton
                            v-if="site.map_url"
                            :href="site.map_url"
                            variant="outline"
                        >
                            <Navigation class="size-4" />
                            Get directions
                        </SiteButton>
                    </div>
                </div>

                <div
                    v-if="block.data.show_map"
                    v-reveal="120"
                    class="overflow-hidden rounded-card border border-site-border bg-site-surface shadow-card lg:col-span-7"
                >
                    <iframe
                        :src="mapSrc"
                        :title="`Map: ${t(site.company_name)}`"
                        class="block h-96 w-full [filter:invert(92%)_hue-rotate(180deg)_contrast(0.9)_saturate(0.7)] lg:h-full lg:min-h-[32rem]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    />
                </div>
            </div>
        </div>
    </SiteSection>
</template>
