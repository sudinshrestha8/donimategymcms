<script setup lang="ts">
import { ArrowUpRight, Navigation, Phone } from '@lucide/vue';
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

function telHref(number: string): string {
    return `tel:${number.replace(/[^\d+]/g, '')}`;
}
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
                        'mt-14 grid gap-10',
                        block.data.show_map && 'lg:grid-cols-12 lg:gap-14',
                    )
                "
            >
                <div
                    v-reveal
                    :class="cn(block.data.show_map && 'lg:col-span-5')"
                >
                    <dl
                        :class="
                            cn(
                                'divide-y border-y',
                                inverted
                                    ? 'divide-white/15 border-white/15'
                                    : 'divide-site-border border-site-heading',
                                !block.data.show_map &&
                                    'sm:grid sm:grid-cols-2 sm:gap-x-10 sm:divide-y-0',
                            )
                        "
                    >
                        <div v-if="site.phones?.length" class="py-5">
                            <dt
                                :class="
                                    cn(
                                        'text-xs tracking-[0.2em] uppercase',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
                            >
                                {{ t(block.data.call_label) || 'Call us' }}
                            </dt>
                            <dd class="mt-1">
                                <a
                                    v-for="phone in site.phones"
                                    :key="phone.number"
                                    :href="telHref(phone.number)"
                                    class="block font-heading text-2xl font-bold tracking-wide underline-offset-4 hover:underline"
                                >
                                    {{ phone.number }}
                                </a>
                            </dd>
                        </div>

                        <div v-if="site.addresses?.length" class="py-5">
                            <dt
                                :class="
                                    cn(
                                        'text-xs tracking-[0.2em] uppercase',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
                            >
                                Visit us
                            </dt>
                            <dd
                                v-for="(item, index) in site.addresses"
                                :key="index"
                                class="mt-1 text-lg"
                            >
                                {{ t(item.address) }}
                            </dd>
                        </div>

                        <div v-if="t(site.working_hours)" class="py-5">
                            <dt
                                :class="
                                    cn(
                                        'text-xs tracking-[0.2em] uppercase',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
                            >
                                Opening hours
                            </dt>
                            <dd class="mt-1 text-lg whitespace-pre-line">
                                {{ t(site.working_hours) }}
                            </dd>
                        </div>

                        <div v-if="site.emails?.length" class="py-5">
                            <dt
                                :class="
                                    cn(
                                        'text-xs tracking-[0.2em] uppercase',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
                            >
                                Email
                            </dt>
                            <dd class="mt-1">
                                <a
                                    v-for="email in site.emails"
                                    :key="email.address"
                                    :href="`mailto:${email.address}`"
                                    class="block text-lg break-all underline-offset-4 hover:underline"
                                >
                                    {{ email.address }}
                                </a>
                            </dd>
                        </div>

                        <div
                            v-if="whatsappUrl || instagram || facebook"
                            class="py-5"
                        >
                            <dt
                                :class="
                                    cn(
                                        'text-xs tracking-[0.2em] uppercase',
                                        inverted
                                            ? 'text-white/60'
                                            : 'text-site-muted',
                                    )
                                "
                            >
                                Message &amp; follow
                            </dt>
                            <dd class="mt-2 flex flex-col gap-2">
                                <a
                                    v-if="whatsappUrl"
                                    :href="whatsappUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex items-center gap-3 text-lg font-medium"
                                >
                                    <SocialIcon
                                        platform="whatsapp"
                                        class="size-5 text-[#1fa855]"
                                    />
                                    <span
                                        class="underline-offset-4 group-hover:underline"
                                    >
                                        {{
                                            t(block.data.whatsapp_label) ||
                                            'Chat on WhatsApp'
                                        }}
                                    </span>
                                    <ArrowUpRight
                                        class="size-4 opacity-50"
                                        aria-hidden="true"
                                    />
                                </a>
                                <a
                                    v-if="instagram"
                                    :href="instagram.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex items-center gap-3 text-lg font-medium"
                                >
                                    <SocialIcon
                                        platform="instagram"
                                        class="size-5 text-site-primary"
                                    />
                                    <span
                                        class="underline-offset-4 group-hover:underline"
                                    >
                                        {{ instagramHandle }}
                                    </span>
                                    <ArrowUpRight
                                        class="size-4 opacity-50"
                                        aria-hidden="true"
                                    />
                                </a>
                                <a
                                    v-if="facebook"
                                    :href="facebook.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex items-center gap-3 text-lg font-medium"
                                >
                                    <SocialIcon
                                        platform="facebook"
                                        class="size-5 text-site-primary"
                                    />
                                    <span
                                        class="underline-offset-4 group-hover:underline"
                                    >
                                        Facebook
                                    </span>
                                    <ArrowUpRight
                                        class="size-4 opacity-50"
                                        aria-hidden="true"
                                    />
                                </a>
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <SiteButton
                            v-if="primaryPhone"
                            :href="telHref(primaryPhone)"
                            variant="accent"
                        >
                            <Phone class="size-4" aria-hidden="true" />
                            Call now
                        </SiteButton>
                        <SiteButton
                            v-if="site.map_url"
                            :href="site.map_url"
                            :variant="inverted ? 'outline-light' : 'outline'"
                        >
                            <Navigation class="size-4" aria-hidden="true" />
                            Get directions
                        </SiteButton>
                    </div>
                </div>

                <div
                    v-if="block.data.show_map"
                    v-reveal
                    class="overflow-hidden rounded-card border border-site-border bg-site-soft lg:col-span-7"
                >
                    <iframe
                        :src="mapSrc"
                        :title="`Map: ${t(site.company_name)}`"
                        class="block h-96 w-full grayscale-[0.4] lg:h-full lg:min-h-[32rem]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    />
                </div>
            </div>
        </div>
    </SiteSection>
</template>
